# Redis Verification

Predis is configured, but `127.0.0.1:6379` currently refuses connections. Redis was not flushed and no shared data was changed. Local cache/rate limiting now uses the database cache store; queue configuration remains Redis and is therefore still unavailable until Redis is started.
