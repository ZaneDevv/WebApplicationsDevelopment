import { createRouter, createWebHistory } from "vue-router";

import Page1 from "@/components/page1.vue";
import Page2 from "@/components/page2.vue";

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: '',
            component: Page1
        },
        {
            path: '/page-1',
            name: 'Page 1',
            component: Page1
        },
        {
            path: '/page-2/:number',
            name: 'Page 2',
            redirect: to => `/page-2/${to.params.number}/show`,

            children: [
                {
                    path: 'show',
                    name: 'show',
                    component: Page2,
                }
            ]
        }
    ]
});

export default router;