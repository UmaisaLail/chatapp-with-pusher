# Real-Time Chat Application

A one-to-one real-time chat application built with Laravel, Vue 3, Inertia.js, and Pusher.

## What Was Built

### Backend (Laravel)

1. **Database Migration** - [database/migrations/2025_12_08_174947_create_messages_table.php](database/migrations/2025_12_08_174947_create_messages_table.php)
   - Messages table with sender, receiver, message content, and read status

2. **Message Model** - [app/Models/Message.php](app/Models/Message.php)
   - Eloquent model with relationships to User model
   - Fillable fields and casts

3. **Chat Controller** - [app/Http/Controllers/ChatController.php](app/Http/Controllers/ChatController.php)
   - `index()` - Display chat page with user list
   - `getMessages(User $user)` - Fetch conversation history
   - `sendMessage(Request $request, User $user)` - Send message with Pusher broadcast

4. **Routes** - [routes/web.php](routes/web.php)
   - `/chat` - Chat interface
   - `/chat/{user}/messages` - Get messages
   - `/chat/{user}/send` - Send message

5. **Configuration**
   - [config/broadcasting.php](config/broadcasting.php) - Pusher broadcasting configuration
   - [.env.example](.env.example) - Updated with Pusher environment variables

### Frontend (Vue 3)

1. **Chat Page** - [resources/js/pages/Chat/Index.vue](resources/js/pages/Chat/Index.vue)
   - User list sidebar
   - Message display area
   - Message input form
   - Real-time message updates via Pusher
   - Auto-scroll to latest message
   - Timestamp formatting

2. **Navigation** - [resources/js/components/AppSidebar.vue](resources/js/components/AppSidebar.vue)
   - Added Chat link to main navigation

### Dependencies Installed

- **Backend**: `pusher/pusher-php-server` (via Composer)
- **Frontend**: `pusher-js` (via npm)

## Quick Start

1. **Set up Pusher credentials** (see [PUSHER_SETUP.md](PUSHER_SETUP.md) for detailed guide)
   ```env
   BROADCAST_CONNECTION=pusher
   PUSHER_APP_ID=your_app_id
   PUSHER_APP_KEY=your_app_key
   PUSHER_APP_SECRET=your_app_secret
   PUSHER_APP_CLUSTER=mt1
   VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
   VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
   ```

2. **Run migrations**
   ```bash
   php artisan migrate
   ```

3. **Build assets**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

4. **Start the server**
   ```bash
   php artisan serve
   ```

5. **Create test users and start chatting!**

## Features

- ✅ Real-time one-to-one messaging using Pusher
- ✅ User selection from list
- ✅ Message history persistence
- ✅ Read status tracking
- ✅ Message timestamps
- ✅ Auto-scroll to latest messages
- ✅ Responsive design
- ✅ Authentication required
- ✅ CSRF protection

## Documentation

For complete Pusher setup instructions, see [PUSHER_SETUP.md](PUSHER_SETUP.md)

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Vue 3, TypeScript, Tailwind CSS
- **Real-time**: Pusher Channels
- **Bridge**: Inertia.js

## File Structure

```
app/
├── Http/Controllers/ChatController.php
├── Models/Message.php

config/
├── broadcasting.php

database/
├── migrations/2025_12_08_174947_create_messages_table.php

resources/js/
├── pages/Chat/Index.vue
├── components/AppSidebar.vue

routes/
├── web.php
```

## Security

- All routes protected by `auth` middleware
- CSRF token validation on all POST requests
- Message validation (max 5000 characters)
- Foreign key constraints for data integrity
- Sanitized user input to prevent XSS

## Next Steps

To extend this application, you could add:
- Group chat functionality
- File/image sharing
- Typing indicators
- Online/offline status
- Message deletion/editing
- Push notifications
- Message search
- Emoji support
- Message reactions

Enjoy your real-time chat application!
