/**
 * Smart Waste Manager - Main JavaScript
 * Handles AJAX, notifications, charts, modals, and real-time updates
 */

// ── CSRF Token Setup ──
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

// ── Utility: Fetch wrapper ──
async function apiFetch(url, options = {}) {
    const defaults = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
    };
    const config = { ...defaults, ...options, headers: { ...defaults.headers, ...options.headers } };
    try {
        const res = await fetch(url, config);
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return await res.json();
    } catch (err) {
        console.error('API Error:', err);
        showAlert('Something went wrong. Please try again.', 'danger');
        throw err;
    }
}

// ── Alerts ──
function showAlert(message, type = 'success', duration = 5000) {
    const icons = { success: '✅', danger: '❌', warning: '⚠️', info: 'ℹ️' };
    const container = document.getElementById('alert-container');
    if (!container) return;
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `<span>${icons[type] || ''} ${message}</span><button class="alert-close" onclick="this.parentElement.remove()">×</button>`;
    container.prepend(alert);
    if (duration) setTimeout(() => alert.remove(), duration);
}

// ── Modal ──
function openModal(id) {
    document.getElementById(id)?.classList.add('active');
}
function closeModal(id) {
    document.getElementById(id)?.classList.remove('active');
}
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
    }
});

// ── Sidebar Toggle (Mobile) ──
function toggleSidebar() {
    document.querySelector('.sidebar')?.classList.toggle('active');
}
function toggleMobileNav() {
    document.querySelector('.nav-links')?.classList.toggle('active');
}

// ── Notifications ──
let notifDropdownOpen = false;
function toggleNotifications() {
    const dropdown = document.getElementById('notif-dropdown');
    if (!dropdown) return;
    notifDropdownOpen = !notifDropdownOpen;
    dropdown.classList.toggle('active', notifDropdownOpen);
    if (notifDropdownOpen) loadNotifications();
}

async function loadNotifications() {
    try {
        const data = await apiFetch('/api/notifications');
        const container = document.getElementById('notif-list');
        const badge = document.getElementById('notif-count');
        if (badge) {
            badge.textContent = data.unread_count;
            badge.style.display = data.unread_count > 0 ? 'flex' : 'none';
        }
        if (container) {
            if (data.notifications.length === 0) {
                container.innerHTML = '<div class="notification-item"><p style="color:var(--text-muted);text-align:center">No notifications</p></div>';
            } else {
                container.innerHTML = data.notifications.map(n => `
                    <div class="notification-item ${n.is_read ? '' : 'unread'}" onclick="markNotifRead(${n.id})">
                        <div class="notif-title">${n.title}</div>
                        <div class="notif-msg">${n.message}</div>
                        <div class="notif-time">${timeAgo(n.created_at)}</div>
                    </div>
                `).join('');
            }
        }
    } catch (e) { /* silent */ }
}

async function markNotifRead(id) {
    await apiFetch(`/api/notifications/${id}/read`, { method: 'PUT' });
    loadNotifications();
}

async function markAllRead() {
    await apiFetch('/api/notifications/read', { method: 'PUT' });
    loadNotifications();
}

// ── Notification Polling ──
function startNotificationPolling(interval = 30000) {
    loadNotifications();
    setInterval(loadNotifications, interval);
}

// ── Assignment Status Update (Collector) ──
async function updateAssignmentStatus(assignmentId, status) {
    try {
        const data = await apiFetch(`/api/assignments/${assignmentId}/status`, {
            method: 'PUT',
            body: JSON.stringify({ status }),
        });
        showAlert(data.message, 'success');
        setTimeout(() => location.reload(), 1500);
    } catch (e) { /* handled by apiFetch */ }
}

// ── Admin: Assign Collector ──
function openAssignModal(requestId) {
    document.getElementById('assign-request-id').value = requestId;
    openModal('assign-modal');
}

async function submitAssignment(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: formData,
        });
        const data = await res.json();
        if (data.success) {
            showAlert(data.message, 'success');
            closeModal('assign-modal');
            setTimeout(() => location.reload(), 1500);
        }
    } catch (e) {
        showAlert('Failed to assign collector.', 'danger');
    }
}

// ── Request Status Polling (User Tracking) ──
function startStatusPolling(requestId, interval = 10000) {
    async function poll() {
        try {
            const data = await apiFetch(`/api/requests/${requestId}`);
            updateStatusUI(data);
        } catch (e) { /* silent */ }
    }
    poll();
    setInterval(poll, interval);
}

function updateStatusUI(request) {
    const statuses = ['pending', 'assigned', 'accepted', 'in_progress', 'collected', 'completed'];
    const currentIdx = statuses.indexOf(request.status);
    statuses.forEach((s, i) => {
        const item = document.getElementById(`timeline-${s}`);
        if (!item) return;
        item.classList.remove('active', 'completed');
        if (i < currentIdx) item.classList.add('completed');
        else if (i === currentIdx) item.classList.add('active');
    });
    const badge = document.getElementById('current-status');
    if (badge) {
        badge.className = `badge badge-${request.status}`;
        badge.textContent = request.status.replace('_', ' ').toUpperCase();
    }
}

// ── Chart.js Initialization ──
function initRequestsChart(labels, data) {
    const ctx = document.getElementById('requestsChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Requests',
                data,
                borderColor: '#10B981',
                backgroundColor: 'rgba(16,185,129,0.1)',
                tension: 0.4, fill: true, pointRadius: 4,
                pointBackgroundColor: '#10B981',
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#94A3B8' } } },
            scales: {
                x: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#94A3B8' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true },
            },
        },
    });
}

function initCategoryChart(labels, data, colors) {
    const ctx = document.getElementById('categoryChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{ data, backgroundColor: colors, borderWidth: 0 }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: '#94A3B8', padding: 15 } } },
            cutout: '65%',
        },
    });
}

// ── Time Ago Helper ──
function timeAgo(dateStr) {
    const diff = (Date.now() - new Date(dateStr)) / 1000;
    if (diff < 60) return 'Just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    return Math.floor(diff / 86400) + 'd ago';
}

// ── Form Validation Helper ──
function validateForm(form) {
    let valid = true;
    form.querySelectorAll('[required]').forEach(input => {
        const err = input.parentElement.querySelector('.form-error');
        if (!input.value.trim()) {
            valid = false;
            input.style.borderColor = 'var(--danger)';
            if (err) err.textContent = 'This field is required';
        } else {
            input.style.borderColor = '';
            if (err) err.textContent = '';
        }
    });
    return valid;
}

// ── Image Preview ──
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
}

// ── Init on DOM Ready ──
document.addEventListener('DOMContentLoaded', () => {
    // Auto-dismiss alerts
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => alert.remove(), 5000);
    });

    // Start notification polling if logged in
    if (document.getElementById('notif-dropdown')) {
        startNotificationPolling();
    }

    // Close dropdowns on outside click
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.notification-bell') && !e.target.closest('.notification-dropdown')) {
            const dd = document.getElementById('notif-dropdown');
            if (dd) { dd.classList.remove('active'); notifDropdownOpen = false; }
        }
    });
});
