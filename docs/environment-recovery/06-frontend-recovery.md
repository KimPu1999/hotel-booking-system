# Frontend recovery

The existing Vite applications were started without creating a second frontend. Admin runs on 127.0.0.1:5173 and customer web on 127.0.0.1:3000 according to the repository's current Vite configuration. Both shell routes returned HTTP 200. The repository now contains scripts/dev-start.sh, dev-stop.sh, dev-status.sh and dev-check.sh; they only record/control processes they start.
