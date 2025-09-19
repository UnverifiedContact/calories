#!/bin/sh

cp git-hooks/* .git/hooks/
chmod +x .git/hooks/*
echo "Hooks installed."

