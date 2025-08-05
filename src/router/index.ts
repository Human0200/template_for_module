import { createRouter, createWebHashHistory, type RouteRecordRaw } from 'vue-router'

import AuthTab from '@/components/tabs/AuthTab.vue'
import FunnelTab from '@/components/tabs/FunnelTab.vue'

import DealsTab from '@/components/tabs/sync/DealsTab.vue'
import ContactsTab from '@/components/tabs/sync/ContactsTab.vue'
import CompanyTab from '@/components/tabs/sync/CompanyTab.vue'
// import ProductsTab from '@/components/tabs/sync/ProductsTab.vue'
import SyncTab from '@/components/tabs/SyncTab.vue'

const routes: Readonly<RouteRecordRaw[]> = [
    { path: '/auth', alias: '', name: 'auth', component: AuthTab },
    { path: '/funnel', name: 'funnel', component: FunnelTab },
    // { path: '/changelog', name: 'changelog', component: ChangeLogTab },
    {
        path: '/sync',
        component: SyncTab,
        name: 'sync',
        children: [
            { path: 'deals', name: 'deals', component: DealsTab },
            { path: 'contacts', name: 'contacts', component: ContactsTab },
            { path: 'company', name: 'company', component: CompanyTab },
            // { path: 'products', name: 'products', component: ProductsTab },
        ],
    },
]

const router = createRouter({
    history: createWebHashHistory(), // Use createWebHashHistory() if not using a server
    routes,
})

export default router
