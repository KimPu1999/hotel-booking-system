# Redis caching

The Home controller uses a locale-specific `luxora:public:home:v1:{locale}` key with a configurable five-minute default. Production must extend keys with site scope and published content version, use stampede protection, and invalidate affected keys after publication or discovery changes. Redis failures must degrade to database reads.

