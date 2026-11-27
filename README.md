# OpenVPN Server for YunoHost

Self-hosted OpenVPN gateway integrated with YunoHost LDAP authentication and an SSO web portal for both regular users and administrators.

## Features

- **User Portal (`/openvpn/`)**:
  - One-click download or copy of a self-contained `.ovpn` profile (with inline `<ca>` and `<tls-crypt>`/`<tls-auth>` keys — no extra files required).
  - Direct YunoHost LDAP login (`openvpn-server.main` permission controls both portal access and VPN authentication).
  - Live view of the user's own active VPN sessions and device setup guides (Windows, macOS, Linux `nmcli`, Android, iOS).
- **Administrator Dashboard (`/openvpn/admin`)**:
  - **Web configuration editor**: Configure port, UDP/TCP protocol, tunnel subnet, full/split tunnel routing, pushed DNS resolvers, ciphers, TLS mode, or edit raw `server.conf` directly and apply changes live.
  - **Version history & rollback**: Keeps the last 3 working configuration snapshots for inspection and 1-click rollback, plus automatic rollback if an invalid configuration prevents OpenVPN from starting.
  - **Certificate management**: Inspect CA and server X.509 certificates, renew the server certificate in place (without invalidating existing user `.ovpn` files), or regenerate the full PKI.
  - **Live connection statistics**: View connected users, client endpoints, virtual VPN IPs, RX/TX traffic counters, session durations, and disconnect individual client sessions.

## Installation

```bash
sudo yunohost app install https://github.com/mrPsycho/openvpn-server_ynh
```

