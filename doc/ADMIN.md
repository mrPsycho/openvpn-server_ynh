### Access & Permissions

- **User portal**: Available at `https://__DOMAIN____PATH__/` to users granted the **OpenVPN Server** (`__APP__.main`) permission. This same permission also controls who can authenticate to the OpenVPN tunnel via LDAP.
- **Administration panel**: Available at `https://__DOMAIN____PATH__/admin` (and via the **Administration** tab in the web interface) to members of the YunoHost `admins` group or users granted the `__APP__.admin` permission.

### Network & Firewall

- OpenVPN listens on port `__PORT__` (`__PROTOCOL__`). Ensure this port is forwarded on your router if your YunoHost server sits behind NAT.
- IPv4 packet forwarding (`/etc/sysctl.d/99-__APP__.conf`) and `iptables` NAT masquerading/forwarding rules are managed automatically when the service starts and preserved across `yunohost firewall reload` via a `post_iptable_rules` hook.

### Important Paths

- Active server & client configurations: `__INSTALL_DIR__/conf/`
- Configuration rollback history (last 3 versions): `__INSTALL_DIR__/conf/history/`
- Easy-RSA PKI & certificates: `__INSTALL_DIR__/pki/`
- Service logs: `/var/log/__APP__/openvpn.log`
