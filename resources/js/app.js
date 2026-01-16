import "../css/app.css";
import "./bootstrap";

import { createInertiaApp } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { createApp, h } from "vue";
import { ZiggyVue } from "../../vendor/tightenco/ziggy";
import UserLayout from "./UserLayout.vue";
import AdminLayout from "./AdminLayout.vue";

import VueMarkdownEditor from '@kangc/v-md-editor';
import '@kangc/v-md-editor/lib/style/base-editor.css';
import vuepressTheme from '@kangc/v-md-editor/lib/theme/vuepress.js';
import '@kangc/v-md-editor/lib/theme/style/vuepress.css';
import enUS from '@kangc/v-md-editor/lib/lang/en-US';

import ToastPlugin from "./plugins/toast";
import Vue3Toastify from "vue3-toastify";
import 'vue3-toastify/dist/index.css'

VueMarkdownEditor.lang.use('en-US', enUS);
VueMarkdownEditor.use(vuepressTheme);

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        const pages = import.meta.glob("./Pages/**/*.vue", { eager: true });
        const page = pages[`./Pages/${name}.vue`];
        if (page && page.default) {
            if (name.startsWith('Admin/')) {
                page.default.layout = AdminLayout;
            } else if (page.default.layout === undefined) {
                page.default.layout = UserLayout;
            }
        }
        return page;
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(VueMarkdownEditor)
            .use(Vue3Toastify, { autoClose: 5000, position: 'top-right' })
            .use(ToastPlugin)
            .mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});
