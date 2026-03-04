import './bootstrap';
import '@iconify/iconify';
import $ from 'jquery';
window.$ = window.jQuery = $;
import 'datatables.net';
import 'datatables.net-dt';
import 'datatables.net-buttons';
import 'datatables.net-buttons-dt';

import Swal from 'sweetalert2';
window.Swal = Swal;

import initSidebar from './layout/sidebar';
import initNavbar from './layout/navbar';
import initDropdown from './layout/dropdown';

import './pages/products';
import './pages/categories';
import './pages/suppliers';

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initNavbar();
    initDropdown();
});