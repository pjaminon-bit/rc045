#!/usr/bin/env bash
# Only local, disposable test containers and fictitious CMS data.
set -euo pipefail
: "${LIGHTHOUSE:?}" "${REPORT_DIR:?}" "${BASE_SHA:?}" "${DEVICE:?}" "${RUNNER_TEMP:?}"
root="$(pwd)"
baseline="$RUNNER_TEMP/rc045-perf-baseline"
name=rc045-perf-test
volume=rc045-perf-test
cleanup() {
  docker rm -f "$name" >/dev/null 2>&1 || true
  docker volume rm "$volume" >/dev/null 2>&1 || true
  git worktree remove --force "$baseline" >/dev/null 2>&1 || true
}
trap cleanup EXIT
git worktree add --detach "$baseline" "$BASE_SHA"
docker build -t rc045-perf:before "$baseline"
docker build -t rc045-perf:after "$root"
preset=()
if [ "$DEVICE" = desktop ]; then preset=(--preset=desktop); fi
export CHROME_PATH="$(command -v google-chrome)"
for stage in before after; do
  docker volume create "$volume" >/dev/null
  docker run -d --name "$name" -p 127.0.0.1:8123:80 -v "$volume:/var/www/html" "rc045-perf:$stage"
  for i in $(seq 1 60); do
    if curl -fsS -H 'X-Forwarded-Proto: https' http://127.0.0.1:8123/ -o /dev/null; then break; fi
    sleep 1
  done
  curl -fsS -H 'X-Forwarded-Proto: https' http://127.0.0.1:8123/ -o /dev/null
  for type in nieuws agenda fotoboek; do
    docker cp "$root/tests/seo-content-fixtures/$type.json" "$name:/var/www/html/data/$type.json"
  done
  docker cp "$root/tests/registration-faq-fixture.json" "$name:/var/www/html/data/faq.json"
  printf '%s\n' '{"text":"Fictieve mededeling voor de performancemeting."}' > "$RUNNER_TEMP/rc045-perf-actueel.json"
  docker cp "$RUNNER_TEMP/rc045-perf-actueel.json" "$name:/var/www/html/data/actueel.json"
  docker exec "$name" sh -c 'mkdir -p /var/www/html/images/fotoboek/seo-fixture/thumbs; cp /var/www/html/images/crawlergroen.jpg /var/www/html/images/fotoboek/seo-fixture/photo.jpg; cp /var/www/html/images/crawlergroen.jpg /var/www/html/images/fotoboek/seo-fixture/thumbs/photo.jpg'
  for page in home crawler aanmelden fotoboek; do
    case "$page" in
      home) path=/ ;;
      crawler) path=/crawlerbaan.html ;;
      aanmelden) path=/aanmelden.html ;;
      fotoboek) path=/fotoboek.html?album=seo-fixture ;;
    esac
    url="http://127.0.0.1:8123$path"
    curl -fsS -H 'X-Forwarded-Proto: https' "$url" -o /dev/null
    "$LIGHTHOUSE" "$url" "${preset[@]}" \
      --only-categories=performance --output=json --output-path="$REPORT_DIR/$stage-$page.json" \
      --chrome-flags="--headless --no-sandbox --disable-dev-shm-usage" \
      --extra-headers='{"X-Forwarded-Proto":"https"}' \
      --max-wait-for-load=45000 \
      --blocked-url-patterns="*fonts.googleapis.com*" "*fonts.gstatic.com*" "*gc.zgo.at*" "*api.open-meteo.com*" "*openstreetmap.org*" "*upload.wikimedia.org*"
  done
  docker rm -f "$name" >/dev/null
  docker volume rm "$volume" >/dev/null
done
