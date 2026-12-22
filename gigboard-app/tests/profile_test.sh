#!/usr/bin/env bash
# Profile tests: account editing, freelancer profile visibility and validation.
cd "$(dirname "$0")/.." || exit 1
DB=$(mktemp -u /tmp/gb_profile_XXXX.sqlite); PORT=8093; B=http://127.0.0.1:$PORT
C=$(mktemp); F=$(mktemp)
php -r '$p=new PDO("sqlite:'$DB'");$p->exec(file_get_contents("tests/sqlite_schema.sql"));'
export GB_DB_DSN="sqlite:$DB" GB_DB_USER="" GB_DB_PASS=""
php -S 127.0.0.1:$PORT -t public tests/dev-router.php >/dev/null 2>&1 & PID=$!
trap 'kill $PID 2>/dev/null; rm -f "$DB" "$C" "$F"' EXIT
sleep 1
pass=0; fail=0
check(){ if [ "$2" = "$3" ]; then echo "PASS  $1"; pass=$((pass+1)); else echo "FAIL  $1 (expected '$3', got '$2')"; fail=$((fail+1)); fi; }
tok(){ curl -s -b "$1" -c "$1" "$B$2" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"//'; }
status(){ local j=$1; shift; curl -s -o /dev/null -w "%{http_code}" -b "$j" -c "$j" "$@"; }
loc(){ local j=$1; shift; curl -s -o /dev/null -w "%{redirect_url}" -b "$j" -c "$j" "$@"; }
page(){ curl -s -b "$1" -c "$1" "$B$2"; }
post(){ local j=$1 path=$2; shift 2; local t; t=$(tok "$j" "$path"); loc "$j" -X POST "$B$path" --data-urlencode "_csrf=$t" "$@"; }
reg(){ local j=$1; shift; local t; t=$(tok "$j" /register); status "$j" -X POST "$B/register" --data-urlencode "_csrf=$t" -d "$1" >/dev/null; }

reg "$C" "name=Client One&email=c@example.com&role=client&password=longpassword1&confirm=longpassword1&terms=1"
reg "$F" "name=Free One&email=f@example.com&role=freelancer&password=longpassword1&confirm=longpassword1&terms=1"

check "profile editor requires login" "$(loc /dev/null "$B/account/edit")" "$B/login"
check "signed-in client sees account editor" "$(status "$C" "$B/account/edit")" "200"
check "client editor omits freelancer-only fields" "$(page "$C" /account/edit | grep -c 'name="skills"')" "0"
check "profile save without CSRF is rejected" "$(status "$F" -X POST "$B/account/edit" -d 'name=Free Updated')" "419"
check "freelancer editor shows profile fields" "$(page "$F" /account/edit | grep -c 'name="skills"')" "1"

check "freelancer profile saves and redirects" "$(post "$F" /account/edit \
  --data-urlencode 'name=Free Updated' \
  --data-urlencode 'phone=0712345678' \
  --data-urlencode 'bio=<script>alert(1)</script>Designer in Nairobi' \
  --data-urlencode 'skills=Logo design, Illustrator, Brand identity' \
  -d 'hourly_rate=1500&portfolio_url=https%3A%2F%2Fportfolio.example%2Ffree')" "$B/account"
check "updated account details persist" "$(page "$F" /account | grep -c 'Free Updated')" "1"
check "freelancer public profile is visible to signed-in client" "$(status "$C" "$B/freelancers/2")" "200"
PROFILE=$(page "$C" /freelancers/2)
check "profile displays the introduction safely" "$(grep -c '&lt;script&gt;alert(1)&lt;/script&gt;' <<< "$PROFILE")" "1"
check "profile skills are separated into tags" "$(grep -c 'Illustrator' <<< "$PROFILE")" "1"
check "profile links to the portfolio" "$(grep -c 'https://portfolio.example/free' <<< "$PROFILE")" "1"
check "private account contact is not shown on public profile" "$(grep -c '0712345678' <<< "$PROFILE")" "0"
check "client accounts do not have a freelancer profile" "$(status "$C" "$B/freelancers/1")" "404"
check "invalid portfolio URL is rejected" "$(post "$F" /account/edit \
  --data-urlencode 'name=Free Updated' \
  --data-urlencode 'bio=Updated bio' \
  --data-urlencode 'skills=Design' \
  -d 'portfolio_url=javascript%3Aalert(1)' >/dev/null; page "$F" /account/edit | grep -c 'valid http or https portfolio URL')" "1"

kill "$PID" 2>/dev/null
echo; echo "$pass passed, $fail failed"; [ "$fail" -eq 0 ]
