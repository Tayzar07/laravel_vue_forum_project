<template>
  <div class="relative">
    <button @click="toggleDropdown" class="cursor-pointer">
      <i class="fa-solid md:text-3xl text-2xl text-blue-600 fa-bell"></i>
    </button>
    <div
      v-if="unreadCount"
      class="absolute md:top-0 top-0.5 -right-0.5 bg-red-600 px-1 md:px-1.5 text-white md:text-xs text-2xs border border-white rounded-full"
    >
      {{ unreadCount }}
    </div>

    <div
      v-if="showDropdown"
      class="absolute overflow-auto max-h-[400px] top-11 md:left-0 z-10 -right-14 border border-gray-300 bg-gray-300 rounded-md md:w-[400px] w-[280px]"
    >
      <div
        class="absolute md:-top-1.5 md:left-3 -top-2 right-16 bg-white triangle"
      ></div>
      <ul>
        <li class="flex px-5 items-center justify-between py-2 border-b">
          <div class="text-gray-600 fw-bold text-md">
            Notifications ({{ totalCount }})
          </div>
          <div class="flex gap-1">
            <span
              @click="markAllAsRead"
              class="cursor-pointer bg-blue-500 text-white px-2 py-1 rounded-md text-xs"
              >Mark All Read</span
            >
            <span
              @click="clearAllNotifications"
              class="cursor-pointer bg-red-500 text-white px-2 py-1 rounded-md text-xs"
              >Clear All</span
            >
          </div>
        </li>

        <!-- Unread Notifications -->
        <div v-if="unreadNotifications.length" class="border-b">
          <li class="px-5 py-2 bg-red-50 text-red-700 font-semibold text-xs">
            Unread ({{ unreadCount }})
          </li>
          <li
            v-for="n in unreadNotifications"
            @click="markAndgoTo(n.data.url, n.id)"
            :key="'unread-' + n.id"
            class="px-5 block cursor-pointer bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm border-b py-3 relative"
          >
            <div class="flex justify-between items-start">
              <p class="flex-1">{{ n.data.message }}</p>
              <div class="flex gap-1 ml-2">
                <button @click.stop="markAsRead(n.id)" class="text-xs">
                  <i class="fa-solid fa-check"></i>
                </button>
                <button @click.stop="deleteNotification(n.id)" class="text-xs">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </div>
          </li>
        </div>

        <!-- Read Notifications -->
        <div v-if="readNotifications.length" class="border-b">
          <li class="px-5 py-2 bg-gray-50 text-gray-700 font-semibold text-xs">
            Read ({{ readNotifications.length }})
          </li>
          <li
            v-for="n in readNotifications"
            @click="goTo(n.data.url)"
            :key="'read-' + n.id"
            class="px-5 cursor-pointer bg-white text-blue-600 text-xs md:text-sm border-b py-3 relative"
          >
            <div class="flex justify-between items-start">
              <p class="flex-1">{{ n.data.message }}</p>
              <div class="flex gap-1 ml-2">
                <button @click.stop="deleteNotification(n.id)" class="text-xs">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </div>
          </li>
        </div>

        <li
          v-if="!allNotifications.length"
          class="h-[150px] flex items-center justify-center px-5 text-center text-gray-500 text-xs md:text-sm border-b py-8"
        >
          <h4>No Notifications ....</h4>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import { Link, router } from "@inertiajs/vue3";
import axios from "axios";

export default {
  data() {
    return {
      allNotifications: [], // All notifications (read + unread)
      unreadNotifications: [], // Only unread notifications
      readNotifications: [], // Only read notifications
      unreadCount: 0,
      totalCount: 0,
      showDropdown: false,
    };
  },
  components: {
    Link,
  },
  methods: {
    async fetchNotifications() {
      try {
        const res = await axios.get("/notifications");
        console.log("All notifications:", res.data.allNotifications);
        console.log("Unread notifications:", res.data.unreadNotifications);
        console.log("Read notifications:", res.data.readNotifications);

        this.allNotifications = res.data.allNotifications;
        this.unreadNotifications = res.data.unreadNotifications;
        this.readNotifications = res.data.readNotifications;
        this.unreadCount = res.data.unreadCount;
        this.totalCount = res.data.totalCount;
      } catch (e) {
        console.error(e);
      }
    },
    async markAllAsRead() {
      try {
        await axios.post("/notifications/mark-all-read");
        await this.fetchNotifications(); // Refresh the data
      } catch (e) {
        console.error(e);
      }
    },
    async markAsRead(notificationId) {
      try {
        await axios.post(`/notifications/${notificationId}/mark-read`);
        await this.fetchNotifications(); // Refresh the data
      } catch (e) {
        console.error(e);
      }
    },
    async deleteNotification(notificationId) {
      try {
        await axios.delete(`/notifications/${notificationId}`);
        await this.fetchNotifications(); // Refresh the data
      } catch (e) {
        console.error(e);
      }
    },
    async clearAllNotifications() {
      try {
        await axios.delete("/notifications");
        await this.fetchNotifications(); // Refresh the data
      } catch (e) {
        console.error(e);
      }
    },
    toggleDropdown() {
      this.showDropdown = !this.showDropdown;
    },
    markAndgoTo(url, notificationId) {
      // Mark as read
      router.post(
        `/notifications/${notificationId}/mark-read`,
        {},
        {
          onFinish: () => {
            // Navigate after marking as read
            router.visit(url);
          },
        }
      );
      this.showDropdown = false;
    },

    markAndgoTo(url, notificationId) {
      // Mark as read
      axios.post(`/notifications/${notificationId}/mark-read`)
    .then(() => {
      // redirect AFTER mark read
      window.location.href = url;
    })
    .catch(() => {
      // even if mark read fails, still go
      window.location.href = url;
    });
      this.showDropdown = false;
    },

    goTo(url) {
      // Navigate after marking as read
      window.location.href = url;

      this.showDropdown = false;
    },
  },
  mounted() {
    this.fetchNotifications();

    window.Echo.private(
      `App.Models.User.${this.$page.props.auth.user.id}`
    ).notification((notification) => {
      console.log("Received notification:", notification);

      // Show toast (global from plugin)
      this.$toast.success(
        notification.data.message || "You have a new notification!"
      );

      // Add the new notification to the beginning of all arrays
      this.allNotifications.unshift(notification);
      this.unreadNotifications.unshift(notification);
      this.unreadCount += 1;
      this.totalCount += 1;

      console.log("Updated all notifications:", this.allNotifications);
      console.log("Updated unread notifications:", this.unreadNotifications);
      console.log("Updated unread count:", this.unreadCount);
    });
  },
};
</script>

<style>
</style>
