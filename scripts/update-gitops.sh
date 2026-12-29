#!/bin/sh
set -eu

: "${GITOPS_TOKEN:?GITOPS_TOKEN is required}"
: "${CI_COMMIT_SHA:?CI_COMMIT_SHA is required}"

API="https://git.home.local/api/v1"
REPO="paal/homelab-k8s"
FILE="clusters/homelab/apps/aoc/kustomization.yaml"
SHORT_SHA=$(printf '%s' "$CI_COMMIT_SHA" | cut -c1-12)
BRANCH="deploy/aoc-$SHORT_SHA"
AUTH="Authorization: token $GITOPS_TOKEN"

prs=$(curl -fsS -H "$AUTH" "$API/repos/$REPO/pulls?state=open&limit=50")
existing=$(printf '%s' "$prs" | jq -r --arg branch "$BRANCH" '.[] | select(.head.ref == $branch) | .number' | head -n 1)
if [ -n "$existing" ]; then
  echo "Pull request #$existing voor $BRANCH bestaat al; niets te doen."
  exit 0
fi

file_json=$(curl -fsS -H "$AUTH" "$API/repos/$REPO/contents/$FILE?ref=main")
file_sha=$(printf '%s' "$file_json" | jq -r '.sha')
current_b64=$(printf '%s' "$file_json" | jq -r '.content')
current=$(printf '%s' "$current_b64" | tr -d '\r\n' | base64 -d)
updated=$(printf '%s\n' "$current" | sed -E "s|^([[:space:]]*newTag:).*$|\1 $CI_COMMIT_SHA|")

if [ "$updated" = "$current" ]; then
  echo "kustomization.yaml staat al op $CI_COMMIT_SHA; niets te doen."
  exit 0
fi

updated_b64=$(printf '%s\n' "$updated" | base64 | tr -d '\r\n')
payload=$(jq -n \
  --arg message "Update AoC image to $SHORT_SHA" \
  --arg content "$updated_b64" \
  --arg sha "$file_sha" \
  --arg branch main \
  --arg new_branch "$BRANCH" \
  '{message: $message, content: $content, sha: $sha, branch: $branch, new_branch: $new_branch}')

curl -fsS -X PUT -H "$AUTH" -H "Content-Type: application/json" \
  "$API/repos/$REPO/contents/$FILE" -d "$payload" >/dev/null

pr_payload=$(jq -n \
  --arg title "Deploy AoC $SHORT_SHA" \
  --arg body "Automatische image-update vanuit de AoC-pipeline. Image: \`git.home.local/paal/aoc:$CI_COMMIT_SHA\`." \
  --arg head "$BRANCH" \
  --arg base main \
  '{title: $title, body: $body, head: $head, base: $base}')
pr=$(curl -fsS -X POST -H "$AUTH" -H "Content-Type: application/json" \
  "$API/repos/$REPO/pulls" -d "$pr_payload")
pr_number=$(printf '%s' "$pr" | jq -r '.number')
echo "Pull request #$pr_number aangemaakt voor $BRANCH."

merge_payload='{"Do":"merge","merge_when_checks_succeed":true,"delete_branch_after_merge":true}'
curl -fsS -X POST -H "$AUTH" -H "Content-Type: application/json" \
  "$API/repos/$REPO/pulls/$pr_number/merge" -d "$merge_payload" >/dev/null
echo "Auto-merge ingesteld voor PR #$pr_number; merge gebeurt zodra de checks groen zijn."
