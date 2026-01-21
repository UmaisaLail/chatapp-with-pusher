# Pusher Setup Guide for Chat Application

This guide will walk you through setting up Pusher for real-time messaging in the chat application.

## Prerequisites

- A Pusher account (free tier available)
- Laravel application running
- Node.js and npm installed

## Step 1: Create a Pusher Account

1. Go to [https://pusher.com](https://pusher.com)
2. Click on "Sign Up" to create a new account
3. Verify your email address

## Step 2: Create a New Pusher Channels App

1. After logging in, you'll be directed to the Pusher dashboard
2. Click on "Channels" from the left sidebar
3. Click "Create app" or "Get Started"
4. Fill in the app details:
   - **App name**: Choose a name (e.g., "My Chat App")
   - **Cluster**: Select the cluster closest to your users (e.g., `us2`, `eu`, `ap1`, `mt1`)
   - **Tech stack**: Select "Laravel" for the backend and "Vue" for the frontend
5. Click "Create app"

## Step 3: Get Your Pusher Credentials

After creating your app, you'll see the App Keys section. You need these credentials:

- **app_id**: Your Pusher application ID
- **key**: Your Pusher application key
- **secret**: Your Pusher application secret
- **cluster**: Your selected cluster (e.g., `mt1`, `us2`, `eu`)

You can always find these credentials by:
1. Going to your Pusher dashboard
2. Selecting your app
3. Clicking on "App Keys" in the left sidebar

## Step 4: Configure Your Laravel Application

### 4.1 Update Environment Variables

Open your `.env` file and update the following variables with your Pusher credentials:

```env
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

**Replace the placeholder values:**
- `your_app_id` → Your actual Pusher App ID
- `your_app_key` → Your actual Pusher Key
- `your_app_secret` → Your actual Pusher Secret
- `mt1` → Your selected cluster (if different)

### 4.2 Clear Configuration Cache

After updating your `.env` file, clear the configuration cache:

```bash
php artisan config:clear
```

## Step 5: Run Database Migrations

Run the migrations to create the messages table:

```bash
php artisan migrate
```

This will create the `messages` table with the following structure:
- `id`: Primary key
- `sender_id`: Foreign key to users table
- `receiver_id`: Foreign key to users table
- `message`: Text content of the message
- `is_read`: Boolean flag for read status
- `created_at` and `updated_at`: Timestamps

## Step 6: Build Frontend Assets

Rebuild your frontend assets to include the Pusher environment variables:

```bash
npm run build
```

For development, you can run:

```bash
npm run dev
```

## Step 7: Test Your Setup

### 7.1 Start the Laravel Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### 7.2 Create Test Users

You need at least 2 users to test the chat functionality. You can:

**Option 1: Register users through the UI**
1. Go to `http://localhost:8000`
2. Click "Register" and create your first user
3. Log out and create a second user

**Option 2: Create users via Tinker**
```bash
php artisan tinker
```

Then run:
```php
User::create([
    'name' => 'User One',
    'email' => 'user1@example.com',
    'password' => bcrypt('password'),
]);

User::create([
    'name' => 'User Two',
    'email' => 'user2@example.com',
    'password' => bcrypt('password'),
]);
```

### 7.3 Test the Chat

1. Open two different browsers (or one normal and one incognito window)
2. Log in as User 1 in the first browser
3. Log in as User 2 in the second browser
4. In both browsers, navigate to the Chat page (click "Chat" in the sidebar)
5. In User 1's browser, select User 2 from the users list
6. In User 2's browser, select User 1 from the users list
7. Send messages from either browser - they should appear in real-time in both windows!

## Step 8: Verify Pusher Connection

### In the Pusher Dashboard

1. Go to your Pusher dashboard
2. Select your app
3. Click on "Debug Console" in the left sidebar
4. When messages are sent in your chat app, you should see events appearing in the debug console
5. Look for events named `message-sent` on the `chat` channel

### In Browser Developer Tools

1. Open your browser's developer console (F12)
2. Go to the Network tab
3. Filter by "WS" (WebSocket)
4. You should see a WebSocket connection to Pusher
5. Click on it to see real-time events being transmitted

## Troubleshooting

### Messages Not Appearing in Real-Time

1. **Check Pusher credentials**: Verify that all credentials in `.env` are correct
2. **Check browser console**: Look for any JavaScript errors
3. **Verify cluster**: Make sure `PUSHER_APP_CLUSTER` matches your Pusher app's cluster
4. **Check Debug Console**: Look at the Pusher Debug Console to see if events are being received
5. **Rebuild assets**: Run `npm run build` or restart `npm run dev`
6. **Clear config cache**: Run `php artisan config:clear`

### CORS Errors

If you see CORS errors in the browser console:
1. Check that your Pusher app settings allow your domain
2. In Pusher dashboard, go to App Settings → Enable client events if needed

### WebSocket Connection Failed

1. **Check cluster**: Ensure the cluster in your `.env` matches your Pusher app
2. **Check firewall**: Make sure WebSocket connections aren't blocked
3. **Check HTTPS**: In production, ensure you're using HTTPS

### Messages Appear But With Delay

1. This is usually fine for the free tier
2. Check your Pusher plan limits
3. Consider upgrading if you need lower latency

## Production Deployment Checklist

Before deploying to production:

- [ ] Update `.env` with production Pusher credentials (don't use development app in production)
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Run `php artisan config:cache` to cache configuration
- [ ] Run `npm run build` to build optimized assets
- [ ] Ensure HTTPS is enabled (required for secure WebSocket connections)
- [ ] Set up proper CSRF token handling
- [ ] Configure allowed origins in Pusher dashboard if using client events
- [ ] Monitor your Pusher usage to avoid hitting plan limits

## Additional Resources

- [Pusher Channels Documentation](https://pusher.com/docs/channels/)
- [Laravel Broadcasting Documentation](https://laravel.com/docs/broadcasting)
- [Pusher JavaScript Client Documentation](https://pusher.com/docs/channels/using_channels/client-api-overview)

## Features Included

The chat application includes:

- ✅ Real-time one-to-one messaging
- ✅ User list with selection
- ✅ Message history
- ✅ Read status tracking
- ✅ Timestamp display
- ✅ Auto-scroll to latest message
- ✅ Responsive design

## API Endpoints

The following endpoints are available:

- `GET /chat` - Display chat page with user list
- `GET /chat/{user}/messages` - Fetch message history with a specific user
- `POST /chat/{user}/send` - Send a message to a specific user

All endpoints require authentication.

## Security Notes

- All chat routes are protected by authentication middleware
- CSRF protection is enabled on all POST requests
- Messages are validated before saving (max 5000 characters)
- User input is sanitized to prevent XSS attacks
- Only authenticated users can send and receive messages

## Support

If you encounter any issues:

1. Check the troubleshooting section above
2. Review the Pusher Debug Console for event delivery
3. Check browser console for JavaScript errors
4. Review Laravel logs in `storage/logs/laravel.log`
5. Consult Pusher support documentation

---

**Happy Chatting! 💬**
