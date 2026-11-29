# App and Optimization Review

## What this app does

Soobi is a Laravel task-management API with an Inertia/React welcome page. The backend supports:

- Registration, login, logout, and token-based authentication using Laravel Sanctum
- User profiles
- Creating, reading, updating, deleting, and listing tasks
- High/medium/low task priorities
- User ownership of tasks
- Task categories and category-based task listings
- Favouriting tasks
- A basic admin-only task listing protected by a `CheckUserRole` middleware
- An initial React/Inertia page based on the Laravel starter template

The current public `/` page is still the generic Laravel starter welcome page. The task-management interface is not implemented in the React frontend; most functionality is exposed as `/api/*` JSON endpoints.

## Validation performed

- `php artisan route:list --except-vendor`: 23 application routes discovered
- `php artisan test --compact`: 2 tests passed
- `npm run types:check`: passed
- `npm run build`: passed
- `git --no-pager status --short`: no generated or source changes remain after validation

---

## Critical

### 1. Missing authorization on task operations
- **Areas:** `TaskController::show`, `destroy`, `gettaskuser`, `getCategories...`, and category modification routes
- **Problem:** Many endpoints use a task or category ID without confirming that the authenticated user is allowed to access or modify it.
- **Impact:** A signed-in user may read or delete another user's task and may attach categories to tasks they do not own.
- **Optimization:** Add policy-based authorization (`$this->authorize`) or scope every lookup through `Auth::user()->tasks()`, with category operations also verifying task ownership.

### 2. Missing ownership checks on profile and user task endpoints
- **Areas:** `UserController::getprofile`, `updateprofile`, `getusertasks`, `ProfileController::show`
- **Problem:** IDs are used directly and the authenticated user's identity is not compared with the requested user/profile.
- **Impact:** User profiles and task lists can be exposed or modified across account boundaries.
- **Optimization:** Remove unnecessary IDs where endpoints represent the current user, or enforce ownership with authorization policies and route-model binding.

### 3. Replace plaintext, publicly exposed task/profile data with API Resources
- **Areas:** All user, profile, task, and category controllers
- **Problem:** Raw Eloquent models are returned, so response shape and exposed fields are not consistently controlled.
- **Impact:** Future model fields can leak accidentally, and API shapes are inconsistent.
- **Optimization:** Create dedicated task, category, profile, and paginated collection resources.

## High

### 4. Add a uniqueness constraint for favourites
- **Area:** `favourites` migration
- **Problem:** The table has no unique constraint on `(user_id, task_id)`.
- **Impact:** Concurrent requests or direct inserts can create duplicate favourites even though the relationship endpoint uses `syncWithoutDetaching`.
- **Optimization:** Add a composite unique index or pivot primary key and cover duplicate-add behavior with tests.

### 5. Add a uniqueness constraint for one profile per user
- **Area:** `profiles` migration
- **Problem:** `user_id` is not unique.
- **Impact:** A user can create multiple profiles, while application methods assume a single profile.
- **Optimization:** Make `user_id` unique and prevent duplicate creation with a database constraint and `updateOrCreate` behavior.

### 6. Add cascade deletion to profile ownership
- **Area:** `profiles` migration
- **Problem:** The profile's `user_id` foreign key has no `cascadeOnDelete`.
- **Impact:** Deleting a user can fail or leave orphaned profile data depending on database behavior.
- **Optimization:** Add `cascadeOnDelete()` and test account deletion.

### 7. Fix task priority validation inconsistency
- **Areas:** `StoreTaskRequest`, `UpdateTaskRequest`, `Task` migration
- **Problem:** Creation requires `high|medium|low`, update requires an integer from 1 to 5, and the database stores an enum of high/medium/low.
- **Impact:** Updates reject the values accepted on creation and could be rejected by the database.
- **Optimization:** Use the same enum validation in both requests and centralize allowed priorities in a backing enum or model method.

### 8. Fix profile image handling
- **Areas:** `ProfileController::store`, `StoreProfileRequest`, `profiles` migration
- **Problem:** The upload is stored only into a local variable, no image field is added to the profile, and no image validation rule exists.
- **Impact:** Uploaded files are not associated with the profile and may accept unsafe or oversized uploads.
- **Optimization:** Validate MIME type and size, save the public storage path to an `image` column, and handle storage failures transactionally.

### 9. Add task and API endpoint test coverage
- **Area:** `tests/`
- **Problem:** Only the generic home-page test exists.
- **Impact:** Authorization, validation, priority handling, favourites, categories, registration, login, and deletion are unverified.
- **Optimization:** Add feature tests for every endpoint and authorization boundary. Add factories and seeders that create consistent related data.

### 10. Implement the task-management React interface
- **Area:** `resources/js/pages/welcome.tsx`
- **Problem:** The frontend is only the Laravel/Inertia starter page.
- **Impact:** The backend API is not usable through the delivered web interface.
- **Optimization:** Replace the starter page with authenticated register/login, task list/detail, create/edit, category, favourite, profile, and priority-filter views.

## Medium

### 11. Paginate collection endpoints
- **Areas:** `getAllTasks`, `index`, `getTasksByPriority`, `getFavouriteTasks`, user task/category task lists
- **Problem:** Queries return complete collections.
- **Impact:** Memory and response size grow as the database grows.
- **Optimization:** Return cursor or page pagination with a standard resource collection format.

### 12. Eager-load relationships and avoid N+1 queries
- **Areas:** Task and user relationship endpoints
- **Problem:** Related models are accessed without consistent eager loading.
- **Impact:** List/detail endpoints can execute one query per parent or relation.
- **Optimization:** Use `with()` and relationship scopes, and add Laravel Debugbar or query-count tests.

### 13. Replace database-specific priority sorting
- **Area:** `TaskController::getTasksByPriority`
- **Problem:** `orderByRaw("FIELD(Priority, 'high','medium','low')")` is MySQL-specific.
- **Impact:** Behavior is not portable to SQLite, PostgreSQL, or future database engines.
- **Optimization:** Store a numeric sort column or map priorities to a portable `CASE` expression.

### 14. Scope task queries to the authenticated user consistently
- **Areas:** `TaskController::update`, `destroy`, `show`, `index`
- **Problem:** Some methods manually compare `user_id`, while others expose or delete by global ID.
- **Impact:** Authorization rules are duplicated and easy to miss.
- **Optimization:** Centralize ownership in `TaskPolicy` and route-model binding.

### 15. Make API responses consistent
- **Areas:** All API controllers
- **Problem:** Status codes and payload shapes differ; deletion returns a 204 with a body, and some methods return raw strings or arrays.
- **Impact:** Frontend/API consumers need endpoint-specific response handling.
- **Optimization:** Establish a response convention with resources, `204` for successful deletion without a body, and consistent validation/error responses.

### 16. Normalize route names and singular/plural conventions
- **Area:** `routes/api.php`
- **Problem:** Routes mix `task/all`, `task/ordered`, `tasks`, and `/user/{id}` patterns.
- **Impact:** The API is difficult to discover and generated Wayfinder actions are inconsistent.
- **Optimization:** Prefer `/api/tasks/all`, `/api/tasks/ordered`, and `/api/users/{user}` while documenting versioned API conventions.

### 17. Move registration mail to a queued job/listener
- **Area:** `UserController::register`
- **Problem:** Welcome email is sent synchronously before returning.
- **Impact:** Registration latency and failures depend on the mail transport.
- **Optimization:** Queue a `WelcomeMail` or dispatch a registration event/listener and add a retry strategy.

### 18. Strengthen authentication and token handling
- **Areas:** `UserController::login`, `logout`, auth configuration
- **Problem:** Login returns the user and a personal access token without rate limiting or explicit token-name/ability design.
- **Impact:** Brute-force risk, broad token capabilities, and inconsistent session behavior.
- **Optimization:** Add login throttling, token abilities, configurable expiry, revoke-on-password-change behavior, and only expose required user fields.

### 19. Improve exception and validation error handling
- **Areas:** `TaskController::destroy`, `gettaskuser`, profile and user methods
- **Problem:** Broad `Exception` handling exposes internal details, and `find()` relationships can be called on `null`.
- **Impact:** 404/500 behavior is inconsistent and internal exception messages may leak.
- **Optimization:** Let Laravel render model-not-found exceptions, remove broad catches, and use `findOrFail`.

### 20. Add database indexes for common filtering
- **Areas:** Tasks and favourites
- **Problem:** `tasks.priority` and relationship foreign keys may need indexes depending on query volume.
- **Impact:** User task filtering, priority sorting, and relationship lookups may degrade.
- **Optimization:** Benchmark with representative data, then add indexed foreign keys/priority and composite indexes where justified.

### 21. Add explicit return types and typed PHP model properties
- **Areas:** Controllers, requests, models, and relationships
- **Problem:** Many methods and relationships omit return type declarations.
- **Impact:** Static analysis and IDE support are weaker; `phpstan` may miss errors.
- **Optimization:** Add `JsonResponse`, `Response`, `BelongsTo`, `HasMany`, `BelongsToMany`, `EloquentCollection`, and scalar types throughout.

### 22. Replace ambiguous validation messages
- **Area:** `StoreTaskRequest::messages`
- **Problem:** Several custom messages are unprofessional, unclear, and contain profanity.
- **Impact:** Poor client and user experience, and a risk of logging/communicating inappropriate text.
- **Optimization:** Replace all custom messages with concise, actionable plain-language errors and keep priority messages consistent.

### 23. Add application configuration and environment documentation
- **Area:** Project documentation and setup
- **Problem:** No application-specific README or setup guide is present.
- **Impact:** Team members cannot quickly discover API behavior, required environment variables, seed data, or frontend workflow.
- **Optimization:** Document setup, authentication, API routes, seed credentials, queue/mail/storage configuration, and test commands.

### 24. Improve seeding robustness
- **Areas:** `TaskFactory`, `TaskSeeder`, `UserSeeder`, `DatabaseSeeder`
- **Problem:** Task factories depend on a random existing user and seeders may produce brittle datasets.
- **Impact:** Factory and seeder behavior can vary or fail in isolated test/setup contexts.
- **Optimization:** Use factory relationships and states, create expected categories/users/tasks deterministically, and document demo credentials.

### 25. Add duplicate and transaction protection to profile registration
- **Area:** Profile and registration flows
- **Problem:** Profile creation and registration create records across separate operations without explicit transaction/duplicate policy.
- **Impact:** Partial writes can leave inconsistent state.
- **Optimization:** Use `updateOrCreate` for profiles and transactions for related writes where atomicity is required.

### 26. Introduce API versioning and route naming
- **Area:** `routes/api.php`
- **Problem:** Routes have no version or stable resource naming.
- **Impact:** Future breaking changes can affect all clients.
- **Optimization:** Introduce `/api/v1` before the public API stabilizes and add route names to all endpoints.

### 27. Add request-side image and profile fields
- **Area:** `StoreProfileRequest`, `UpdateProfileRequest`
- **Problem:** The store request does not validate the `image` file used by the controller.
- **Impact:** Unsupported files and request data may reach storage.
- **Optimization:** Add `image` validation to both profile request flows and upload authorization/cleanup behavior.
