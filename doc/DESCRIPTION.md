OpenVPN Server turns your YunoHost instance into a self-hosted VPN gateway authenticated directly against YunoHost's LDAP user directory, paired with an integrated SSO web portal for both regular users and server administrators.

### User Features

- **One-click `.ovpn` export**: Authenticated YunoHost users can download a ready-to-import, self-contained `.ovpn` profile (with CA certificate and TLS channel key bundled inline—no extra certificate files needed) or copy it directly.
- **YunoHost LDAP login**: Connect from Windows, macOS, Linux, Android, or iOS using your standard YunoHost username and password. Access is governed by YunoHost's `openvpn-server.main` permission.
- **Personal connection status**: Users can see whether their account currently has active VPN sessions, assigned virtual IP, and traffic counters.

### Administrator Features

- **Web configuration editor**: Tune VPN port, UDP/TCP protocol, tunnel subnet, full-tunnel vs split-tunnel routing, pushed DNS resolvers, cipher suites, custom server/client directives, or edit raw `server.conf` directly from the browser.
- **Versioned configuration history & automatic rollback**: Automatically retains the last 3 configuration snapshots so administrators can inspect previous configs and restore any version in one click. Failed configuration changes automatically roll back to the last working version.
- **Certificate lifecycle management**: Inspect CA and server X.509 certificate validity/fingerprints, renew the server certificate in place (keeping existing user `.ovpn` files valid), or regenerate the full PKI (CA, server certificate, and TLS key).
- **Live connection statistics**: Monitor active client connections, real endpoints, virtual IPs, session duration, RX/TX traffic counters, and disconnect individual sessions in real time.
