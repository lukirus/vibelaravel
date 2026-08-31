#!/bin/bash
# Jalankan: ./scripts/qc_loop.sh
# Berhenti: Ctrl+C

cd "$(dirname "$0")/.."

LOCKFILE=".tasks.lock"
INTERVAL_SECONDS=15   # jeda antar cek TASKS.md

echo "[QC] loop started, checking TASKS.md every ${INTERVAL_SECONDS}s"

while true; do
  (
    flock -w 30 200 || { echo "[QC] lock busy, skip this cycle"; exit 0; }
    /home/luki/bin/myclaude.sh deepseek -p "$(cat .claude/prompts/qc_prompt.md)" \
      --allowedTools "Read,Edit,Bash,Grep,Glob" \
      --permission-mode acceptEdits \
      --output-format text
  ) 200>"$LOCKFILE"

  sleep "$INTERVAL_SECONDS"
done
