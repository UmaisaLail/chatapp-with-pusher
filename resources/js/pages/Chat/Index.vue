<template>
  <AppShell>
    <template #header>
      <AppHeader>
        <Heading>Chat</Heading>
      </AppHeader>
    </template>

    <div class="flex h-[calc(100vh-4rem)]">
      <div class="w-1/3 border-r border-gray-200 overflow-y-auto">
        <div class="p-4">
          <h2 class="text-lg font-semibold mb-4">Users</h2>
          <div class="space-y-2">
            <button
              v-for="user in users"
              :key="user.id"
              @click="selectUser(user)"
              :class="[
                'w-full text-left p-3 rounded-lg transition-colors relative',
                selectedUser?.id === user.id
                  ? 'bg-blue-100 border border-blue-500'
                  : 'hover:bg-gray-100 border border-transparent',
              ]"
            >
              <div class="flex items-center gap-2">
                <div class="relative">
                  <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-white font-semibold">
                    {{ user.name.charAt(0).toUpperCase() }}
                  </div>
                  <div
                    v-if="user.is_online"
                    class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"
                  ></div>
                </div>
                <div class="flex-1">
                  <div class="font-medium flex items-center justify-between">
                    <span>{{ user.name }}</span>
                    <span
                      v-if="user.unread_count > 0"
                      class="bg-blue-500 text-white text-xs rounded-full px-2 py-0.5 min-w-[20px] text-center"
                    >
                      {{ user.unread_count }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-500">
                    <span v-if="user.is_online" class="text-green-600">Online</span>
                    <span v-else>{{ formatLastSeen(user.last_seen_at) }}</span>
                  </div>
                </div>
              </div>
            </button>
          </div>
        </div>
      </div>

      <div class="flex-1 flex flex-col">
        <div v-if="selectedUser" class="flex-1 flex flex-col">
          <div class="bg-white border-b border-gray-200 p-4">
            <div class="flex items-center gap-3">
              <div class="relative">
                <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-white font-semibold text-lg">
                  {{ selectedUser.name.charAt(0).toUpperCase() }}
                </div>
                <div
                  v-if="selectedUser.is_online"
                  class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 rounded-full border-2 border-white"
                ></div>
              </div>
              <div class="flex-1">
                <h3 class="font-semibold">{{ selectedUser.name }}</h3>
                <p class="text-xs text-gray-500">
                  <span v-if="isUserTyping" class="text-blue-500 italic">typing...</span>
                  <span v-else-if="selectedUser.is_online" class="text-green-600">Online</span>
                  <span v-else>{{ formatLastSeen(selectedUser.last_seen_at) }}</span>
                </p>
              </div>
            </div>
          </div>

          <div ref="messagesContainer" class="flex-1 overflow-y-auto p-4 space-y-4">
            <div
              v-for="message in messages"
              :key="message.id"
              :class="[
                'flex',
                message.sender_id === $page.props.auth.user.id ? 'justify-end' : 'justify-start',
              ]"
            >
              <div
                :class="[
                  'max-w-xs lg:max-w-md px-4 py-2 rounded-lg',
                  message.sender_id === $page.props.auth.user.id
                    ? 'bg-blue-500 text-white'
                    : 'bg-gray-200 text-gray-900',
                ]"
              >
                <p class="break-words">{{ message.message }}</p>
                <div
                  :class="[
                    'text-xs mt-1 flex items-center gap-1',
                    message.sender_id === $page.props.auth.user.id
                      ? 'text-blue-100 justify-end'
                      : 'text-gray-500',
                  ]"
                >
                  <span>{{ formatTime(message.created_at) }}</span>
                  <span v-if="message.sender_id === $page.props.auth.user.id" class="flex items-center ml-1">
                    <!-- Read - Blue Double Check -->
                    <svg v-if="message.is_read" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12"></polyline>
                      <polyline points="20 6 9 17 4 12" transform="translate(4, 0)"></polyline>
                    </svg>
                    <!-- Delivered - Gray Double Check -->
                    <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12"></polyline>
                      <polyline points="20 6 9 17 4 12" transform="translate(4, 0)"></polyline>
                    </svg>
                  </span>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white border-t border-gray-200 p-4">
            <form @submit.prevent="sendMessage" class="flex gap-2">
              <input
                v-model="newMessage"
                @input="handleTyping"
                type="text"
                placeholder="Type a message..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <button
                type="submit"
                :disabled="!newMessage.trim()"
                class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Send
              </button>
            </form>
          </div>
        </div>

        <div v-else class="flex-1 flex items-center justify-center text-gray-500">
          <p>Select a user to start chatting</p>
        </div>
      </div>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, nextTick, onMounted, onUnmounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppShell from '@/components/AppShell.vue'
import AppHeader from '@/components/AppHeader.vue'
import Heading from '@/components/Heading.vue'
import Pusher from 'pusher-js'

const $page = usePage()

interface User {
  id: number
  name: string
  email: string
  is_online: boolean
  last_seen_at: string | null
  unread_count: number
}

interface Message {
  id: number
  sender_id: number
  receiver_id: number
  message: string
  is_read: boolean
  created_at: string
  sender: { id: number; name: string }
  receiver: { id: number; name: string }
}

const props = defineProps<{
  users: User[]
}>()

const users = ref<User[]>(props.users)
const selectedUser = ref<User | null>(null)
const messages = ref<Message[]>([])
const newMessage = ref('')
const messagesContainer = ref<HTMLElement | null>(null)
const isUserTyping = ref(false)
let pusher: Pusher | null = null
let typingTimeout: ReturnType<typeof setTimeout> | null = null
let heartbeatInterval: ReturnType<typeof setInterval> | null = null
let lastSeenUpdateInterval: ReturnType<typeof setInterval> | null = null

const selectUser = async (user: User) => {
  selectedUser.value = user
  // Reset unread count when selecting user
  user.unread_count = 0
  await loadMessages(user.id)
}

const loadMessages = async (userId: number) => {
  try {
    const response = await fetch(`/chat/${userId}/messages`)
    messages.value = await response.json()
    await nextTick()
    scrollToBottom()
  } catch (error) {
    console.error('Failed to load messages:', error)
  }
}

const handleTyping = () => {
  if (!selectedUser.value) return

  fetch(`/chat/${selectedUser.value.id}/typing`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    },
    body: JSON.stringify({ isTyping: true }),
  })

  if (typingTimeout) clearTimeout(typingTimeout)

  typingTimeout = setTimeout(() => {
    if (!selectedUser.value) return
    fetch(`/chat/${selectedUser.value.id}/typing`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      },
      body: JSON.stringify({ isTyping: false }),
    })
  }, 2000)
}

const sendMessage = async () => {
  if (!newMessage.value.trim() || !selectedUser.value) return

  if (typingTimeout) {
    clearTimeout(typingTimeout)
    fetch(`/chat/${selectedUser.value.id}/typing`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      },
      body: JSON.stringify({ isTyping: false }),
    })
  }

  const messageToSend = newMessage.value
  newMessage.value = ''

  router.post(
    `/chat/${selectedUser.value.id}/send`,
    { message: messageToSend },
    {
      preserveState: true,
      preserveScroll: true,
      onError: (errors) => {
        console.error('Failed to send message:', errors)
        newMessage.value = messageToSend
      },
    }
  )
}

const scrollToBottom = () => {
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
  }
}

const formatTime = (timestamp: string) => {
  const date = new Date(timestamp)
  return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
}

const formatLastSeen = (lastSeenAt: string | null) => {
  if (!lastSeenAt) return 'Last seen recently'

  const date = new Date(lastSeenAt)

  // Check if date is valid
  if (isNaN(date.getTime())) return 'Last seen recently'

  const now = new Date()
  const diffInMs = now.getTime() - date.getTime()
  const diffInMinutes = Math.floor(diffInMs / 60000)

  if (diffInMinutes < 1) return 'Last seen just now'
  if (diffInMinutes < 60) return `Last seen ${diffInMinutes}m ago`

  const diffInHours = Math.floor(diffInMinutes / 60)
  if (diffInHours < 24) return `Last seen ${diffInHours}h ago`

  const diffInDays = Math.floor(diffInHours / 24)
  if (diffInDays < 7) return `Last seen ${diffInDays}d ago`

  return `Last seen on ${date.toLocaleDateString()}`
}

const updateOnlineStatus = (isOnline: boolean) => {
  fetch('/chat/online-status', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    },
    body: JSON.stringify({ isOnline }),
  })
}

onMounted(() => {
  updateOnlineStatus(true)

  // Send heartbeat every 30 seconds to keep user online
  heartbeatInterval = setInterval(() => {
    updateOnlineStatus(true)
  }, 30000)

  // Update last seen times every 60 seconds
  lastSeenUpdateInterval = setInterval(() => {
    // Trigger reactivity by creating new array
    users.value = [...users.value]
  }, 60000)

  pusher = new Pusher(import.meta.env.VITE_PUSHER_APP_KEY, {
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
  })

  const channel = pusher.subscribe('chat')
  channel.bind('message-sent', (data: { message: Message }) => {
    const isForCurrentChat = selectedUser.value &&
      (data.message.sender_id === selectedUser.value.id ||
        data.message.receiver_id === selectedUser.value.id)

    if (isForCurrentChat) {
      const exists = messages.value.find((m) => m.id === data.message.id)
      if (!exists) {
        messages.value.push(data.message)
        nextTick(() => scrollToBottom())
      }
    } else {
      // Increment unread count for user not currently selected
      const user = users.value.find((u) => u.id === data.message.sender_id)
      if (user && data.message.receiver_id === $page.props.auth.user.id) {
        user.unread_count = (user.unread_count || 0) + 1
      }
    }
  })

  channel.bind('user-typing', (data: { userId: number; receiverId: number; isTyping: boolean }) => {
    if (selectedUser.value && data.userId === selectedUser.value.id) {
      isUserTyping.value = data.isTyping
    }
  })

  channel.bind('user-status-changed', (data: { userId: number; isOnline: boolean; lastSeenAt: string }) => {
    const user = users.value.find((u) => u.id === data.userId)
    if (user) {
      user.is_online = data.isOnline
      user.last_seen_at = data.lastSeenAt
    }
    if (selectedUser.value && selectedUser.value.id === data.userId) {
      selectedUser.value.is_online = data.isOnline
      selectedUser.value.last_seen_at = data.lastSeenAt
    }
  })

  channel.bind('messages-read', (data: { senderId: number; receiverId: number; messageIds: number[] }) => {
    // Update read status for messages sent by current user
    if (data.senderId === $page.props.auth.user.id) {
      data.messageIds.forEach((messageId) => {
        const message = messages.value.find((m) => m.id === messageId)
        if (message) {
          message.is_read = true
        }
      })
    }
  })

  window.addEventListener('beforeunload', () => {
    updateOnlineStatus(false)
  })
})

onUnmounted(() => {
  updateOnlineStatus(false)

  if (heartbeatInterval) {
    clearInterval(heartbeatInterval)
  }

  if (lastSeenUpdateInterval) {
    clearInterval(lastSeenUpdateInterval)
  }

  if (pusher) {
    pusher.disconnect()
  }
})
</script>
