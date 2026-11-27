#!/bin/bash

#=================================================
# COMMON VARIABLES AND CUSTOM HELPERS
#=================================================

ovpn_prepare_dirs() {
    mkdir -p "$install_dir/bin" "$install_dir/conf/history" "$install_dir/pki" "$install_dir/runtime" "$install_dir/www"
    chown root:root "$install_dir" "$install_dir/bin"
    chmod 755 "$install_dir" "$install_dir/bin"

    chown "$app:www-data" "$install_dir/www"
    chmod 750 "$install_dir/www"

    chown -R "$app:$app" "$install_dir/conf" "$install_dir/runtime"
    chmod 700 "$install_dir/conf" "$install_dir/conf/history"
    chmod 750 "$install_dir/runtime"

    mkdir -p "/var/log/$app"
    chown -R "$app:$app" "/var/log/$app"
    chmod 750 "/var/log/$app"
}

ovpn_deploy_helpers_and_web() {
    local version
    version=$(ynh_read_manifest "version")

    ynh_config_add --template="ovpn-ctl" --destination="$install_dir/bin/ovpn-ctl"
    ynh_config_add --template="ovpn-firewall" --destination="$install_dir/bin/ovpn-firewall"
    chown root:root "$install_dir/bin/ovpn-ctl" "$install_dir/bin/ovpn-firewall"
    chmod 755 "$install_dir/bin/ovpn-ctl" "$install_dir/bin/ovpn-firewall"

    ynh_config_add --template="auth-ldap.conf" --destination="$install_dir/conf/auth-ldap.conf"
    chown "$app:$app" "$install_dir/conf/auth-ldap.conf"
    chmod 600 "$install_dir/conf/auth-ldap.conf"

    ynh_config_add --template="index.php" --destination="$install_dir/www/index.php"
    chown "$app:www-data" "$install_dir/www/index.php"
    chmod 640 "$install_dir/www/index.php"
}

ovpn_configure_sysctl() {
    echo "net.ipv4.ip_forward = 1" > "/etc/sysctl.d/99-$app.conf"
    chmod 644 "/etc/sysctl.d/99-$app.conf"
    sysctl -p "/etc/sysctl.d/99-$app.conf" >/dev/null 2>&1 || true
}

ovpn_add_ctl_units() {
    touch "$install_dir/runtime/ctl.trigger"
    chown "$app:$app" "$install_dir/runtime/ctl.trigger"
    chmod 600 "$install_dir/runtime/ctl.trigger"

    ynh_config_add --template="ctl.service" --destination="/etc/systemd/system/$app-ctl.service"
    ynh_config_add --template="ctl.path" --destination="/etc/systemd/system/$app-ctl.path"
    chmod 644 "/etc/systemd/system/$app-ctl.service" "/etc/systemd/system/$app-ctl.path"
    systemctl daemon-reload
    systemctl enable --now "$app-ctl.path" --quiet
}

ovpn_remove_ctl_units() {
    systemctl disable --now "$app-ctl.path" --quiet 2>/dev/null || true
    ynh_delete_file_checksum "/etc/systemd/system/$app-ctl.path" 2>/dev/null || true
    ynh_delete_file_checksum "/etc/systemd/system/$app-ctl.service" 2>/dev/null || true
    ynh_safe_rm "/etc/systemd/system/$app-ctl.path"
    ynh_safe_rm "/etc/systemd/system/$app-ctl.service"
    systemctl daemon-reload
}
