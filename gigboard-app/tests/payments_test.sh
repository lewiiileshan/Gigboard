#!/usr/bin/env bash
# Payment tests: participant access and tracking-only status transitions.
cd "$(dirname "$0")/.." || exit 1
DB=$(mktemp -u /tmp/gb_payments_XXXX.sqlite); PORT=8092; B=http://127.0.0.1:$PORT
C=$(mktemp); F=$(mktemp); C2=$(mktemp)
php -r '$p=new PDO("sqlite:'$DB'");$p->exec(file_get_contents("tests/sqlite_schema.sql"));'
export GB_DB_DSN="sqlite:$DB" GB_DB_USER="" GB_DB_PASS=""
php -S 127.0.0.1:$PORT -t public tests/dev-router.php >/dev/null 2>&1 & PID=$!
trap 'kill $PID 2>/dev/null; rm -f "$DB" "$C" "$F" "$C2"' EXIT
sleep 1
pass=0; fail=0
check(){ if [ "$2" = "$3" ]; then echo "PASS  $1"; pass=$((pass+1)); else echo "FAIL  $1 (expected '$3', got '$2')"; fail=$((fail+1)); fi; }
tok(){ curl -s -b "$1" -c "$1" "$B$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
status(){ local j=$1; shift; curl -s -o /dev/null -w "%{http_code}" -b "$j" -c "$j" "$@"; }
loc(){ local j=$1; shift; curl -s -o /dev/null -w "%{redirect_url}" -b "$j" -c "$j" "$@"; }
page(){ curl -s -b "$1" -c "$1" "$B$2"; }
post(){ local j=$1 path=$2; shift 2; local t; t=$(tok "$j" /payments); loc "$j" -X POST "$B$path" --data-urlencode "_csrf=$t" "$@"; }
reg(){ local j=$1; shift; local t; t=$(tok "$j" /register); status "$j" -X POST "$B/register" --data-urlencode "_csrf=$t" -d "$1" >/dev/null; }
create_gig(){ local id=$1; local t; t=$(tok "$C" /gigs/create); status "$C" -X POST "$B/gigs/create" --data-urlencode "_csrf=$t" -d "title=Payment test gig $id&description=A sufficiently detailed task for payment tracking number $id.&category_id=1&budget=3000&location=Nairobi" >/dev/null; }
apply_and_hire(){ local gig=$1; local t; t=$(tok "$F" "/gigs/$gig"); status "$F" -X POST "$B/gigs/$gig/apply" --data-urlencode "_csrf=$t" -d 'proposal=I will complete this carefully and share regular updates&price=2500' >/dev/null; t=$(tok "$C" "/gigs/$gig"); status "$C" -X POST "$B/applications/$gig/hire" --data-urlencode "_csrf=$t" >/dev/null; }

reg "$C" "name=Client One&email=c@example.com&role=client&password=longpassword1&confirm=longpassword1&terms=1"
reg "$F" "name=Free One&email=f@example.com&role=freelancer&password=longpassword1&confirm=longpassword1&terms=1"
reg "$C2" "name=Client Two&email=c2@example.com&role=client&password=longpassword1&confirm=longpassword1&terms=1"
create_gig 1
create_gig 2
apply_and_hire 1
apply_and_hire 2

check "payments page requires login" "$(loc /dev/null "$B/payments")" "$B/login"
check "client can view their payment records" "$(status "$C" "$B/payments")" "200"
check "freelancer can view their payment records" "$(status "$F" "$B/payments")" "200"
check "amount appears in KES" "$(page "$C" /payments | grep -c 'KES 2,500')" "2"
check "no-money-movement disclaimer is visible" "$(page "$C" /payments | grep -c 'does not collect, hold, verify or transfer funds')" "1"
check "unrelated client cannot access payment action" "$(status "$C2" -X POST "$B/payments/1/report" -d '_csrf=bad')" "404"
check "freelancer cannot use client report action" "$(status "$F" -X POST "$B/payments/1/report" -d '_csrf=bad')" "403"
check "payment report requires CSRF" "$(status "$C" -X POST "$B/payments/1/report" -d 'reference=abc')" "419"
check "client reports external payment with reference" "$(post "$C" /payments/1/report -d 'reference=MPESA123')" "$B/payments"
check "reference is recorded without processing money" "$(php -r '$p=new PDO("sqlite:'$DB'");echo $p->query("select status||\":\"||reference from payments where id=1")->fetchColumn();')" "awaiting_confirmation:MPESA123"
check "freelancer sees confirmation action for reported payment" "$(page "$F" /payments | grep -c 'Confirm receipt')" "1"
check "client cannot confirm freelancer receipt" "$(status "$C" -X POST "$B/payments/1/confirm" -d '_csrf=bad')" "403"
check "freelancer confirms receipt" "$(post "$F" /payments/1/confirm)" "$B/payments"
check "confirmed status is visible" "$(page "$C" /payments | grep -c 'class="tag ok">Confirmed</span>')" "1"
check "confirmed payment cannot be confirmed again" "$(status "$F" -X POST "$B/payments/1/confirm" --data-urlencode "_csrf=$(tok "$F" /payments)")" "403"
post "$C" /payments/2/report -d 'reference=MPESA456' >/dev/null
check "freelancer can dispute an awaiting payment" "$(post "$F" /payments/2/dispute)" "$B/payments"
check "disputed status is visible" "$(page "$C" /payments | grep -c 'class="tag danger">Disputed</span>')" "1"

kill "$PID" 2>/dev/null
echo; echo "$pass passed, $fail failed"; [ "$fail" -eq 0 ]
