#!/bin/bash
#------------------------------
# Grace Corsaw
# gcors
# CSC 368 – Assignment 2
# Feburary 1, 2026
#------------------------------
who | awk '{print $1}' | sort
