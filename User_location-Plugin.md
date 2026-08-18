# User_Location Plugin

User_Location estimates a visitor's country/location from their IP address using IP2Location LITE data. Other plugins can use that result for language selection, advertising, or location-based features.

## Before enabling it

- IP location is an estimate and can be wrong, especially with VPNs, mobile networks, proxies, and corporate gateways.
- An IP address may be personal data under applicable privacy law. Document the purpose and retention behavior in your privacy information.
- Do not use IP location as the only control for legal eligibility, identity, billing, or emergency decisions.

## Installation requirement

The plugin description identifies the installation archive/database tables that must be imported. A server administrator should follow the paths shown by the plugin on your installation and make a database backup first. Do not paste a database password into screenshots or shell history.

After installation, test IPv4 and IPv6 visitors and confirm the fallback when no location is found.

## Language selection

The plugin can choose language from the browser preference or estimated IP location. Browser preference is usually more respectful of a user's choice. Always leave a visible language selector so users can correct an inaccurate automatic choice.

## Related location and user plugins

| Plugin | Added value |
| --- | --- |
| [AD_Server_Location](AD_Server_Location-Plugin) | Chooses where an advertising campaign may appear. |
| [Video Location Block](Video_Location_Block-Plugin) | Controls the countries where a video is available. |
| [CustomizeUser](CustomizeUser-Plugin) | Controls registration, verification, and user options. |

## Common questions

**Why is the country wrong?** IP databases are estimates and can be affected by VPNs, proxies, mobile networks, IPv6, and stale data.

**What happens when no country is detected?** Test the dependent plugin's fallback; advertising and video-block rules may behave differently.
