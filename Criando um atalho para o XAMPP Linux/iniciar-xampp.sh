#!/usr/bin/env bash
set -e

MANAGER="/opt/lampp/manager-linux-x64.run"

if [ ! -x "$MANAGER" ]; then
    notify-send "XAMPP" "Gerenciador gráfico não encontrado em $MANAGER." -i dialog-error 2>/dev/null || true
    exit 1
fi

xhost +SI:localuser:root >/dev/null 2>&1 || true

pkexec env DISPLAY="$DISPLAY" XAUTHORITY="$XAUTHORITY" "$MANAGER"
