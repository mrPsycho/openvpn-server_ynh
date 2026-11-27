#!/bin/bash
# Test script for OpenVPN Server YunoHost package
# Usage: ssh root@<server> < test_install.sh

set -e

echo "=== Testing OpenVPN Server Package Installation ==="

MAIN_DOMAIN=$(yunohost domain list --output-as json | jq -r '.main')

echo "Removing any existing installation..."
yunohost app remove openvpn-server --purge 2>/dev/null || true

echo "Installing OpenVPN server package on ${MAIN_DOMAIN}/openvpn..."
yunohost app install https://github.com/mrPsycho/openvpn-server_ynh \
  --args "domain=${MAIN_DOMAIN}&path=/openvpn&init_main_permission=all_users&port=1194&protocol=udp&default_route=true&dns_provider=google" \
  --force

echo ""
echo "=== Installation Complete. Checking files ==="

INSTALL_DIR="/var/www/openvpn-server"
ls -la "$INSTALL_DIR/conf"

if [ -f "$INSTALL_DIR/conf/client-base.ovpn" ]; then
    echo "✓ client-base.ovpn generated ($(stat -c%s "$INSTALL_DIR/conf/client-base.ovpn") bytes)"
    head -12 "$INSTALL_DIR/conf/client-base.ovpn"
else
    echo "✗ client-base.ovpn NOT found!"
    exit 1
fi

echo ""
echo "=== Checking service status ==="
systemctl status openvpn-server --no-pager || true
systemctl status openvpn-server-ctl.path --no-pager || true

echo ""
echo "=== Test Complete ==="
