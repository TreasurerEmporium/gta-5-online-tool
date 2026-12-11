#!/bin/sh
set -eu
python -m venv .venv
. .venv/bin/activate
pip install -e .
echo installed gta-5-online-tool
# 9gr8-022b
