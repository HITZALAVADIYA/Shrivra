# Laravel Event Management - Cleanup Plan

## Summary of Unused Features Found:

### 1. COMPLETELY UNUSED CONTROLLERS:
- **RoutePlanningController** - Empty class, no methods
- **MonitoringController** - Uses non-existent Transaction model (broken)

### 2. UNUSED MODELS:
- **Cliente** - Not used anywhere
- **Pedido** - Not used anywhere

### 3. UNUSED DATABASE MIGRATIONS:
- `2026_02_12_153334_create_clientes_table.php`
- `2026_02_12_153344_create_pedidos_table.php`

### 4. UNUSED VIEWS (manager folder):
- `resources/views/manager/dashboard.blade.php`
- `resources/views/manager/event/add.blade.php`
- `resources/views/manager/event/edit.blade.php`
- `resources/views/manager/events/analytics.blade.php`

### 5. UNUSED ROUTES:
- `/monitoring` - MonitoringController route (broken)

### 6. DEAD LINKS IN SIDEBAR:
- "Support" link - href="#" (dead link)

### 7. NAMING INCONSISTENCIES:
- **ManagerAnalyticsController.php** - file name is ManagerAnalyticsController but class is AdminAnalyticsController

### 8. DUPLICATE FUNCTIONALITY:
- EventController::analytics() duplicates ManagerAnalyticsController::index()

---

## Cleanup Tasks:

### PHASE 1: Remove Unused Controllers
- [ ] 1.1 Delete `app/Http/Controllers/RoutePlanningController.php`
- [ ] 1.2 Delete `app/Http/Controllers/MonitoringController.php`
- [ ] 1.3 Remove `/monitoring` route from `routes/web.php`

### PHASE 2: Remove Unused Models
- [ ] 2.1 Delete `app/Models/Cliente.php`
- [ ] 2.2 Delete `app/Models/Pedido.php`

### PHASE 3: Remove Unused Database Migrations
- [ ] 3.1 Delete `database/migrations/2026_02_12_153334_create_clientes_table.php`
- [ ] 3.2 Delete `database/migrations/2026_02_12_153344_create_pedidos_table.php`

### PHASE 4: Remove Unused Views (manager folder)
- [ ] 4.1 Delete `resources/views/manager/dashboard.blade.php`
- [ ] 4.2 Delete `resources/views/manager/event/add.blade.php`
- [ ] 4.3 Delete `resources/views/manager/event/edit.blade.php`
- [ ] 4.4 Delete `resources/views/manager/events/analytics.blade.php`
- [ ] 4.5 Delete `resources/views/manager/event/` directory (if empty)
- [ ] 4.6 Delete `resources/views/manager/events/` directory (if empty)
- [ ] 4.7 Delete `resources/views/manager/` directory (if empty)

### PHASE 5: Fix Sidebar Dead Link
- [ ] 5.1 Remove or fix "Support" link in `resources/views/partials/sidebar.blade.php`

### PHASE 6: Fix Naming Inconsistencies
- [ ] 6.1 Rename class in `app/Http/Controllers/ManagerAnalyticsController.php` from `AdminAnalyticsController` to `ManagerAnalyticsController`

### PHASE 7: Remove Duplicate Functionality (OPTIONAL - requires review)
- [ ] 7.1 Review if ManagerAnalyticsController is needed or if EventController::analytics() is sufficient
- [ ] 7.2 If removing ManagerAnalyticsController, also remove its route

### PHASE 8: Verify Cleanup
- [ ] 8.1 Check for any remaining broken routes
- [ ] 8.2 Verify all remaining features work correctly
- [ ] 8.3 Run database migrations to ensure clean state
