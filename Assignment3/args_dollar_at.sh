#!/usr/bin/bash
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 3
# February 8, 2026
#------------------------------
i=1
for arg in "$@"; do
   echo "$i: $arg"
   i=$((i + 1))
done

