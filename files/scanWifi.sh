#!/bin/bash

iw wlan0 scan |grep -E "SSID: [A-Za-z]+" |cut -d : -f 2 > /var/www/html/wifi
