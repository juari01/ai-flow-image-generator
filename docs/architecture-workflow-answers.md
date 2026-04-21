## Question 1: Database Connection Scaling

I would first reduce the pool sizes. The current setup allows 900 possible connections, but PostgreSQL only allows 500, so it is unsafe. I would start with something like `pool_size=10` and `max_overflow=5` per service, then load test and adjust based on real usage.

I would add PgBouncer between the services and PostgreSQL. This lets the services reuse a smaller number of real database connections instead of every service opening too many direct connections. I would also check for slow queries and open transactions using `pg_stat_activity`, `pg_stat_statements`, and application logs.

To prevent this from happening again, I would set a connection budget per service and monitor it. I would add alerts for high connection usage, idle-in-transaction connections, slow queries, and PgBouncer pool saturation. Any new service should have its database pool reviewed before deployment.

## Question 2: Single-Process Services

I would scale the services by running more workers and more instances. A single Uvicorn process is not enough for production traffic. I would start by adding Uvicorn workers based on CPU count, for example `uvicorn app.main:app --workers 4`, then test CPU, memory, latency, and error rate.

Using Uvicorn workers directly is simple and works fine for many cases. Gunicorn with Uvicorn workers gives more process management features, like worker restarts, timeouts, and better production control. For production, I would usually prefer Gunicorn with Uvicorn workers, for example `gunicorn app.main:app -k uvicorn.workers.UvicornWorker -w 4`.

For heavy blocking work like video assembly or transcription, I would not run it directly inside async endpoints. I would move it to background workers using Celery, RQ, or a queue system. The API should accept the request, create a job, return a job ID, and let the frontend poll or subscribe for status updates.

## Question 3: Safe Development Workflow

First, I would stop editing files directly on the production server. I would put the code in Git, create branches for changes, and deploy from tagged commits or the main branch. I would also create a simple staging environment that matches production as closely as possible.

For database changes, I would introduce migrations using a tool like Alembic for Python or Laravel migrations if it is a Laravel app. I would avoid random raw SQL changes on production. Every schema change should be reviewed, committed, tested locally, tested on staging, and backed up before running in production.

To avoid bad deployments taking down the app, I would add a basic CI pipeline that runs tests and lint checks before deployment. I would also keep deployment reversible by using releases, backups, and rollback commands. The first things I would set up are Git workflow, backups, staging, migrations, and basic health checks. More advanced CI/CD and blue-green deployments can come later.

## Question 4: Debugging a Production Issue

First, I would confirm the issue and check if it started after a deployment or traffic spike. I would check the main API logs with `journalctl -u main-api -f` or the app log files, then look for the most common 500 error stack trace. I would also check system health with commands like `top`, `df -h`, `free -m`, and `systemctl status main-api`.

Next, I would check dependencies. Since only the main API is failing, I would check database connections, slow queries, Redis, external APIs, and any service the main API depends on. For PostgreSQL, I would use `SELECT * FROM pg_stat_activity;` and check for too many connections, locked queries, or long-running transactions. I would also check recent logs from Nginx or the load balancer to see which endpoints are failing.

To fix it without taking the platform offline, I would avoid restarting everything blindly. If the issue is one endpoint, I would disable or rate-limit that endpoint if possible. If it is a bad deploy, I would roll back to the previous known-good release. After the incident, I would add alerts, better logs, error tracking like Sentry, health checks, and tests for the broken path.

## Question 5: Frontend at Scale

I would first add error tracking, because it gives quick value. A tool like Sentry would show real frontend errors from users instead of waiting for users to report bugs. I would also add basic logging around failed API calls so we know what is breaking in production.

Next, I would add a small amount of testing around the most important user flows. I would not try to test everything immediately. I would start with Playwright tests for login, main form submission, and any payment or critical workflow. I would also add a few component tests for reusable components if they are causing bugs.

For state management, I would not add a big library just because the app is growing. If the main problem is server data, I would use TanStack Query for API data, caching, loading states, and retries. I would keep local UI state in React. I would only add Zustand or another state library if multiple unrelated parts of the app need to share complex client-side state.

## Question 6: Working with a Messy Codebase

I would first map how the app works instead of rewriting anything. I would run the app locally, read the README if there is one, inspect environment variables, routes, services, database tables, and logs. Useful commands would be `rg`, `tree`, `git log`, `git grep`, and checking API routes or framework-specific route lists like `php artisan route:list` or FastAPI docs.

Then I would identify the risky areas. I would look for code that changes often, causes production bugs, handles payments or user data, or blocks new features. Those areas should be cleaned first. Messy code that works and rarely changes can stay messy for a while, because rewriting everything is risky and usually wastes time.

For a non-technical person, I would explain it like a house that was built quickly and works, but some wiring and plumbing are hard to maintain. I would show a simple list: what is working, what is risky, what should be fixed first, and what can wait. I would connect each technical problem to business impact, like slower feature delivery, higher bug risk, or harder onboarding.
