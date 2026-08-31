#!/bin/bash
# Jalankan: ./scripts/programmer_loop.sh
# Berhenti: Ctrl+C

cd "$(dirname "$0")/.."

LOCKFILE=".tasks.lock"
INTERVAL_SECONDS=15   # jeda antar cek TASKS.md

echo "[PROGRAMMER] loop started, checking TASKS.md every ${INTERVAL_SECONDS}s"

while true; do
  (
    flock -w 30 200 || { echo "[PROGRAMMER] lock busy, skip this cycle"; exit 0; }
    /home/luki/bin/myclaude.sh claude -p "$(cat .claude/prompts/programmer_prompt.md)" \
      --allowedTools "Read,Edit,Write,Bash,Grep,Glob" \
      --permission-mode acceptEdits \
      --output-format text
  ) 200>"$LOCKFILE"

  sleep "$INTERVAL_SECONDS"
done
