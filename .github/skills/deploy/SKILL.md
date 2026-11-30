---
name: deploy
description: "Deploy the ORCODOM public demo over SSH. Use when asked to deploy, release, update, rebuild, or restart the demo at coop.marcosmercedes.com."
argument-hint: "Optional release context"
user-invocable: true
disable-model-invocation: false
---

# Deploy the ORCODOM demo

Deploy only on explicit request. A request to edit, test, commit, or push code
does not authorize deployment.

1. Read the production and HTTPS sections of [README.md](../../../README.md).
   Confirm that the intended release is committed and pushed to `origin/main`.
   Do not commit, push, discard, or stash changes as part of a deployment
   without separate authorization.
2. Review pending migrations against the running demo before deploying. The
   script can roll back containers, not database changes. Stop before running
   it if the previous release cannot run against the migrated schema.
3. From the repository root, run `bash scripts/deploy-orcodom.sh`. Use the
   script's trusted SSH, backup, migration, and public health checks instead of
   copying local files or running a manual deployment. Do not seed or reset
   the database on an update.
4. Report the deployed SHA and HTTPS health at
   `https://coop.marcosmercedes.com/up`. On failure, identify the failed step
   and whether the previous release is healthy. Do not print the production
   environment file, credentials, or resolved Compose configuration.

Routine deploys do not change host Nginx, Cloudflare, or TLS configuration.
If the release changes the origin configuration, handle that separately using
the HTTPS instructions.
