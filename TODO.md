# TODO: Remove Unused Tables and Mail Features

## Task 1: Drop Unused Tables
- [ ] Create migration to drop clientes and pedidos tables

## Task 2: Remove Mail Classes (Delete files)
- [ ] Delete: app/Mail/EmailNotificationsEnabled.php
- [ ] Delete: app/Mail/EventJoinedMail.php

## Task 3: Remove Email Templates (Delete files)
- [ ] Delete: resources/views/emails/notifications_enabled.blade.php
- [ ] Delete: resources/views/emails/event_joined.blade.php

## Task 4: Modify EventController
- [ ] Remove: use App\Mail\EventJoinedMail;
- [ ] Remove: use Illuminate\Support\Facades\Mail;
- [ ] Remove: Email sending code in joinEvent method (lines 134-146)

## Task 5: Modify AuthController
- [ ] Remove: use Illuminate\Support\Facades\Mail;
- [ ] Modify: updateSettings method to remove email_notifications handling

## Task 6: Modify User Model
- [ ] Remove: 'email_notifications' from $fillable array
- [ ] Remove: 'email_notifications' => 'boolean' from casts

## Task 7: Modify Settings View
- [ ] Remove: Email Notifications section from settings.blade.php

## Task 8: Run Migrations and Clear Cache
- [ ] Run: php artisan migrate
- [ ] Run: php artisan cache:clear
