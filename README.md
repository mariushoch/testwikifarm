# testwikifarm
Configuration and shell scripts to set up a farm of test wikis using the mw cli.

# Installation
Clone MediaWiki and clone this repo into its extensions dir. Then create a relative symlink to this `LocalSettings.php` from the MediaWiki root folder. Finally set up [`mw` cli](https://www.mediawiki.org/wiki/Cli) and run `setup.sh`.

## DNS rebinding
As `*.local.wmftest.net` is a public domain that resolves to localhost, [DNS rebinding protection](https://en.wikipedia.org/wiki/DNS_rebinding#DNS_Based) might interfere when attempting to resolve it.

# Environment for browser tests (for wikidatawiki)

```bash
export MW_SERVER=http://wikidatawiki.mediawiki.local.wmftest.net:8080/
export MW_SCRIPT_PATH=/w
export MEDIAWIKI_USER=Admin
export MEDIAWIKI_PASSWORD=mwddpassword
```

## Slowness due to "slow DNS"
If DNS is very slow, this might be due to [LLMNR](https://en.wikipedia.org/wiki/Link-Local_Multicast_Name_Resolution). To simply (non-permanently) disable it for all NICs:

```lang=shell
for nic in $(grep -oP '(?<= |^)[a-zA-Z0-9]+(?=:)' /proc/net/dev | grep -v '^lo$'); do resolvectl llmnr "$nic" off; done
```

Then re-start the dns-proxy-server container `mw docker mediawiki stop; mw docker mediawiki start`.

# Activating Xdebug
For web requests set the `XDEBUG_SESSION_START=some_session_name` `GET` parameter [(further info)](https://xdebug.org/docs/step_debug#manual-init).

For CLI scripts use `XDEBUG_SESSION=1 php test.php` (inside the MediaWiki container) [(see also)](https://www.mediawiki.org/wiki/Cli/guide/Docker-Development-Environment/MediaWiki#Triggering_for_requests).
