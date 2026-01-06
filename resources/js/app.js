import './bootstrap';
import 'bootstrap';

// jQuery initialization (jika diperlukan)
import $ from 'jquery';
window.$ = $;
window.jQuery = $;

// Bootstrap components initialization
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;
// import React from 'react';
// import { createRoot } from 'react-dom/client';
// import { createInertiaApp } from '@inertiajs/inertia-react';
// import { InertiaProgress } from '@inertiajs/progress';
// import AppLayout from './Layouts/AppLayout';

// createInertiaApp({
//   resolve: name => {
//     const page = require(`./Pages/${name}`).default;
//     // set layout default jika halaman tidak menentukan layout sendiri
//     page.layout = page.layout || (page => <AppLayout children={page} />);
//     return page;
//   },
//   setup({ el, App, props }) {
//     createRoot(el).render(<App {...props} />);
//   },
// });

// InertiaProgress.init();
