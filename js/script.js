// Sidebar Toggle
const el = document.getElementById("wrapper");
const toggleButton = document.getElementById("menu-toggle");

toggleButton.onclick = function () {
    el.classList.toggle("toggled");
};

// Navigation / SPA Logic
function showSection(sectionId) {
    // 1. Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(sec => sec.classList.add('d-none'));

    // 2. Show target section
    const target = document.getElementById(`section-${sectionId}`);
    if (target) {
        target.classList.remove('d-none');
    }

    // 3. Update Sidebar Active State
    const links = document.querySelectorAll('.list-group-item');
    links.forEach(link => {
        link.classList.remove('active');
        // Reset borders/colors if custom override needed, 
        // but the class toggle handles main styling
    });

    const activeLink = document.getElementById(`link-${sectionId}`);
    if (activeLink) {
        activeLink.classList.add('active');
    }

    // 4. Update Header Title
    const title = document.getElementById('page-title');
    title.innerText = sectionId.charAt(0).toUpperCase() + sectionId.slice(1);

    // Close sidebar on mobile after selection
    if (window.innerWidth < 768) {
        el.classList.remove("toggled"); // Actually toggled means HIDDEN on mobile usually, wait, styles say toggled means visible on mobile?
        // Checking CSS: #sidebar-wrapper { margin-left: -15rem MOBILE }. toggled { margin-left: 0 }.
        // So toggled = VISIBLE on mobile. 
        // We want to HIDE it. So remove 'toggled' class.
        el.classList.remove("toggled");
    }
}

// Add event listeners to sidebar links
document.getElementById('link-dashboard').addEventListener('click', () => showSection('dashboard'));
document.getElementById('link-projects').addEventListener('click', () => showSection('projects'));
document.getElementById('link-analytics').addEventListener('click', () => showSection('analytics'));
document.getElementById('link-team').addEventListener('click', () => showSection('team'));
document.getElementById('link-messages').addEventListener('click', () => showSection('messages'));
document.getElementById('link-settings').addEventListener('click', () => showSection('settings'));

// Mock Data
const kpiData = [
    { title: "Total Revenue", value: "$45.2k", change: "+12%", icon: "fa-dollar-sign", color: "linear-gradient(135deg, #6366f1, #8b5cf6)" },
    { title: "Active Users", value: "8,540", change: "+5.4%", icon: "fa-users", color: "linear-gradient(135deg, #3b82f6, #06b6d4)" },
    { title: "New Tasks", value: "142", change: "-2.1%", icon: "fa-tasks", color: "linear-gradient(135deg, #f59e0b, #d97706)" },
    { title: "Pending Req", value: "24", change: "+0.8%", icon: "fa-envelope", color: "linear-gradient(135deg, #ef4444, #b91c1c)" }
];

const projects = [
    { name: "Website Redesign", client: "Acme Corp", status: "In Progress", members: [1, 2, 3], due: "2024-11-15", statusColor: "warning", progress: 60 },
    { name: "App Migration", client: "Globex Inc", status: "Completed", members: [4, 5], due: "2024-10-20", statusColor: "success", progress: 100 },
    { name: "Marketing Camp", client: "Soylent Corp", status: "Pending", members: [2], due: "2024-12-01", statusColor: "danger", progress: 15 },
    { name: "Dashboard UI", client: "Initech", status: "In Progress", members: [1, 3, 5], due: "2024-11-30", statusColor: "warning", progress: 45 },
    { name: "AI Integration", client: "Cyberdyne", status: "In Progress", members: [1, 4], due: "2025-01-14", statusColor: "info", progress: 30 }
];

const activities = [
    { text: "John Doe changed status of Project A", time: "25 mins ago" },
    { text: "System alert: Database overload", time: "2 hours ago" },
    { text: "New client registered: Cyberdyne", time: "4 hours ago" },
    { text: "Weekly report generated", time: "1 day ago" }
];

const teamMembers = [
    { name: "Alice Freeman", role: "Frontend Dev", id: 1 },
    { name: "Bob Smith", role: "Backend Dev", id: 2 },
    { name: "Charlie Davis", role: "Designer", id: 3 },
    { name: "Diana Prince", role: "Project Manager", id: 4 },
    { name: "Ethan Hunt", role: "DevOps", id: 5 },
    { name: "Fiona Gallagher", role: "QA Engineer", id: 6 },
    { name: "George Martin", role: "Content Writer", id: 7 },
    { name: "Hannah Lee", role: "Marketing", id: 8 },
];

const contacts = [
    { name: "Alice Freeman", lastMsg: "Can you check the PR?", id: 1 },
    { name: "Bob Smith", lastMsg: "Server is up.", id: 2 },
    { name: "Charlie Davis", lastMsg: "New mockups are ready.", id: 3 },
];

// Initialize Dashboard
document.addEventListener("DOMContentLoaded", function () {
    renderKPIs();
    renderCharts(); // Dashboard Charts
    renderAnalyticsChart(); // Analytics Page Chart
    renderTable(); // Dashboard Mini Table
    renderAllProjects(); // Projects Page Table
    renderActivity();
    renderTeam();
    renderMessages();
});

function renderKPIs() {
    const container = document.getElementById("kpi-section");
    let html = "";
    kpiData.forEach(kpi => {
        html += `
        <div class="col-md-6 col-lg-3">
            <div class="kpi-card shadow-sm" style="background: ${kpi.color}">
                <div>
                    <h6 class="text-white-50 text-uppercase small fw-bold">${kpi.title}</h6>
                    <h3 class="mb-0 fw-bold">${kpi.value}</h3>
                    <small class="text-white small"><i class="fas fa-arrow-up me-1"></i>${kpi.change} Since last month</small>
                </div>
                <i class="fas ${kpi.icon} kpi-icon text-white"></i>
            </div>
        </div>`;
    });
    container.innerHTML = html;
}

function renderTable() {
    const tbody = document.getElementById("project-table-body");
    // Show only first 4
    let html = "";
    projects.slice(0, 4).forEach(p => {
        html += `
        <tr>
            <td><span class="fw-bold text-white">${p.name}</span></td>
            <td>${p.client}</td>
            <td><span class="status-badge bg-${p.statusColor} text-dark">${p.status}</span></td>
            <td>
                <div class="d-flex">
                    ${p.members.map(m => `<img src="https://ui-avatars.com/api/?name=User+${m}&background=random" class="rounded-circle border border-dark" width="25" height="25" style="margin-right: -8px;">`).join('')}
                </div>
            </td>
            <td>${p.due}</td>
            <td>
                <button class="btn btn-sm btn-outline-light border-0"><i class="fas fa-ellipsis-h"></i></button>
            </td>
        </tr>`;
    });
    tbody.innerHTML = html;
}

function renderAllProjects() {
    const tbody = document.getElementById("all-projects-body");
    let html = "";
    projects.forEach(p => {
        html += `
        <tr>
            <td><span class="fw-bold text-white">${p.name}</span></td>
            <td>${p.client}</td>
            <td><span class="status-badge bg-${p.statusColor} text-dark">${p.status}</span></td>
             <td>
                <div class="d-flex">
                    ${p.members.map(m => `<img src="https://ui-avatars.com/api/?name=User+${m}&background=random" class="rounded-circle border border-dark" width="25" height="25" style="margin-right: -8px;">`).join('')}
                </div>
            </td>
            <td>
                <div class="progress" style="height: 6px; width: 100px;">
                    <div class="progress-bar bg-${p.statusColor}" role="progressbar" style="width: ${p.progress}%"></div>
                </div>
            </td>
            <td>${p.due}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    tbody.innerHTML = html;
}

function renderActivity() {
    const container = document.getElementById("activity-feed");
    let html = "";
    activities.forEach(a => {
        html += `
        <div class="activity-item">
            <p class="mb-1 small text-white">${a.text}</p>
            <span class="text-secondary small" style="font-size: 0.75rem;">${a.time}</span>
        </div>`;
    });
    container.innerHTML = html;
}

function renderTeam() {
    const container = document.getElementById("team-grid");
    let html = "";
    teamMembers.forEach(m => {
        html += `
        <div class="col-md-6 col-lg-3">
            <div class="card glass-card team-card text-center p-4">
                <img src="https://ui-avatars.com/api/?name=${m.name}&background=random&size=128" class="rounded-circle mb-3 shadow" width="80" height="80">
                <h5 class="text-white fw-bold mb-1">${m.name}</h5>
                <p class="text-secondary small mb-3">${m.role}</p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-sm btn-outline-light rounded-circle"><i class="fab fa-linkedin-in"></i></button>
                    <button class="btn btn-sm btn-outline-light rounded-circle"><i class="fab fa-twitter"></i></button>
                    <button class="btn btn-sm btn-outline-primary rounded-circle"><i class="fas fa-envelope"></i></button>
                </div>
            </div>
        </div>`;
    });
    container.innerHTML = html;
}

function renderMessages() {
    const container = document.getElementById("message-contacts");
    let html = "";
    contacts.forEach(c => {
        html += `
        <a href="#" class="list-group-item list-group-item-action bg-transparent border-0 text-white p-3 border-bottom border-light">
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=${c.name}&background=random" class="rounded-circle me-3" width="40">
                <div>
                    <h6 class="mb-0 fw-bold">${c.name}</h6>
                    <small class="text-white-50 text-truncate d-block" style="max-width: 150px;">${c.lastMsg}</small>
                </div>
            </div>
        </a>`;
    });
    container.innerHTML = html;
}

function renderCharts() {
    // Shared Chart Config
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';

    // Main Chart (Dashboard)
    const ctx1 = document.getElementById('mainChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Sales',
                data: [12000, 19000, 3000, 5000, 20000, 30000],
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Pie Chart (Dashboard)
    const ctx2 = document.getElementById('pieChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'In Progress'],
            datasets: [{
                data: [55, 25, 20],
                backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { color: 'white' } }
            }
        }
    });
}

function renderAnalyticsChart() {
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Visitors',
                data: [450, 520, 480, 600, 550, 700, 650],
                backgroundColor: '#a855f7',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}
