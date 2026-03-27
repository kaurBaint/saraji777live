@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<style>
    :root {
        --primary: #ff6a00;
        --primary-dark: #e55a00;
        --accent: #ff8533;
        --gradient: linear-gradient(135deg, #ff7b1a 0%, #ff9f43 100%);
        --bg: #f8fafc;
        --card: rgba(255, 255, 255, 0.85);
        --glass: rgba(255, 255, 255, 0.75);
        --border: rgba(255, 255, 255, 0.3);
        --text: #1e293b;
        --muted: #64748b;
        --shadow: 0 10px 30px rgba(0,0,0,0.1);
        --shadow-lg: 0 20px 50px rgba(255, 106, 0, 0.15);
    }

    body {
        background: linear-gradient(135deg, #fff4e6 0%, #fef3e6 50%, #fff8f0 100%);
        font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
        min-height: 100vh;
    }

    .container {
        padding: 20px 16px 140px;
        max-width: 500px;
        margin: 0 auto;
    }

    /* Premium Header with Glass Effect */
    .profile-header {
        background: var(--gradient);
        color: white;
        padding: 28px 24px 50px;
        border-radius: 0 0 32px 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .profile-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="60" fill="white" opacity="0.07"/><circle cx="80" cy="80" r="80" fill="white" opacity="0.05"/></svg>') repeat;
        pointer-events: none;
    }

    .profile-header h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 6px 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .profile-header p {
        font-size: 15px;
        opacity: 0.95;
        margin: 5px;
    }

    /* Floating Profile Card */
    .profile-card {
        background: var(--glass);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border);
        border-radius: 28px;
        padding: 24px;
        margin: 10px 12px 24px;
        position: relative;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 18px;
        z-index: 2;
    }

    .avatar {
        width: 80px;
        height: 80px;
        background: var(--gradient);
        color: white;
        border-radius: 24px;
        font-size: 36px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(255, 106, 0, 0.3);
        flex-shrink: 0;
    }

    .user-info h3 {
        font-size: 22px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 6px 0;
    }

    .user-info p {
        color: var(--muted);
        font-size: 15px;
        margin: 0;
        font-weight: 500;
    }

    /* Stats Grid - Modern Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin: 20px 0;
    }

    .stat-card {
        background: var(--card);
        backdrop-filter: blur(10px);
        padding: 18px;
        border-radius: 20px;
        text-align: center;
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        transition:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(255, 106, 0, 0.15);
        }
    }

    .stat-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--primary);
        margin: 8px 0 4px;
    }

    .stat-label {
        font-size: 13.5px;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Section Title */
    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        margin: 28px 0 14px;
        padding-left: 4px;
    }

    /* Category & History Cards */
    .item-card {
        background: var(--card);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: var(--shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .item-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0,0.12);
    }

    .item-left strong {
        font-size: 16px;
        color: var(--text);
    }

    .item-left small {
        color: var(--muted);
        font-size: 13px;
    }

    .item-right {
        text-align: right;
    }

    .accuracy-badge {
        font-weight: 800;
        font-size: 18px;
        color: var(--primary);
    }

    /* Action Buttons */
    .actions {
        display: flex;
        gap: 14px;
        margin-top: 30px;
    }

    }

    .btn {
        flex: 1;
        padding: 16px;
        border: none;
        border-radius: 18px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .btn-export {
        background: var(--gradient);
        color: white;
    }

    .btn-clear {
        background: #ef4444;
        color: white;
    }

    .btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: var(--muted);
        background: var(--card);
        border-radius: 20px;
        margin: 20px 0;
        border: 2px dashed #cbd5e1;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.4;
    }
</style>

<div class="container">

    <!-- Premium Header -->
    <div class="profile-header">
        <h1>My Profile</h1>
        <p>Track your quiz journey & performance</p>
    </div>

    <!-- Floating Profile Info -->
    <div class="profile-card">
        <div class="avatar">
            {{ strtoupper(substr(session('user_data')['name'] ?? 'U', 0, 1)) }}
        </div>
        <div class="user-info">
            <h3>{{ session('user_data')['name'] ?? 'Guest User' }}</h3>
            <p>+91 {{ session('user_data')['phone_number'] ?? '0000000000' }}</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value" id="totalQuizzes">0</div>
            <div class="stat-label">Total Quizzes</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" id="bestScore">0/0</div>
            <div class="stat-label">Best Score</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" id="accuracy">0%</div>
            <div class="stat-label">Accuracy</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" id="avgScore">0%</div>
            <div class="stat-label">Average</div>
        </div>
    </div>

    <!-- Top Categories -->
    <h3 class="section-title">Strongest Categories</h3>
    <div id="categoryList"></div>

    <!-- Recent Attempts -->
    <h3 class="section-title">Recent Attempts</h3>
    <div id="historyList"></div>

    <div class="empty-state" id="emptyState">
        <i class="fa-regular fa-face-meh-blank"></i>
        <h3>No quiz history yet</h3>
        <p>Play your first quiz to see stats here!</p>
    </div>

    <!-- Action Buttons -->
        <button class="btn btn-clear" id="btnClear">
            Clear History
        </button>
    </div>
</div>

<script>
function getHistory() {
    try {
        return JSON.parse(localStorage.getItem("quiz_history") || "[]");
    } catch { return []; }
}

function buildProfile() {
    const history = getHistory();
    const total = history.length;

    document.getElementById('totalQuizzes').textContent = total;

    if (total === 0) {
        document.getElementById('emptyState').style.display = 'block';
        return;
    }

    document.getElementById('emptyState').style.display = 'none';

    let best = 0, bestTotal = 1, correctSum = 0, totalSum = 0;
    const catMap = {};

    history.forEach(h => {
        const score = h.score || h.correct || 0;
        const totalQ = h.total || 10;
        correctSum += score;
        totalSum += totalQ;
        if (score > best) { best = score; bestTotal = totalQ; }

        const cat = h.category || "General";
        if (!catMap[cat]) catMap[cat] = {c:0, t:0};
        catMap[cat].c += score;
        catMap[cat].t += totalQ;
    });

    document.getElementById('bestScore').textContent = `\( {best}/ \){bestTotal}`;
    const accuracy = Math.round((correctSum / totalSum) * 100);
    document.getElementById('accuracy').textContent = accuracy + '%';
    document.getElementById('avgScore').textContent = accuracy + '%';

    // Top Categories
    const catList = document.getElementById('categoryList');
    catList.innerHTML = Object.keys(catMap)
        .sort((a,b) => (catMap[b].c/catMap[b].t) - (catMap[a].c/catMap[a].t))
        .slice(0,4)
        .map(cat => {
            const p = Math.round((catMap[cat].c / catMap[cat].t) * 100);
            return `
                <div class="item-card">
                    <div class="item-left">
                        <strong>${cat}</strong>
                        <br><small>\( {catMap[cat].c}/ \){catMap[cat].t} correct</small>
                    </div>
                    <div class="accuracy-badge">${p}%</div>
                </div>`;
        }).join('');

    // Recent History
    document.getElementById('historyList').innerHTML = history
        .slice(-6)
        .reverse()
        .map(h => {
            const pct = Math.round((h.score / h.total) * 100);
            const date = new Date(h.date).toLocaleDateString('en-IN', {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'});
            return `
                <div class="item-card">
                    <div class="item-left">
                        <strong>${h.category}</strong>
                        <br><small class="text-muted">${date}</small>
                    </div>
                    <div class="item-right">
                        <div class="accuracy-badge">\( {h.score}/ \){h.total}</div>
                        <small>${pct}%</small>
                    </div>
                </div>`;
        }).join('');
}

// Buttons
document.getElementById('btnClear').onclick = () => {
    if (confirm('Clear all quiz history permanently?')) {
        localStorage.removeItem('quiz_history');
        location.reload();
    }
};

document.getElementById('btnExport').onclick = () => {
    const h = getHistory();
    if (h.length === 0) return alert('No data to export');

    let csv = "Date,Category,Score,Total,Accuracy\n";
    h.forEach(r => {
        const acc = Math.round((r.score / r.total) * 100);
        csv += `\( {r.date}, \){r.category},\( {r.score}, \){r.total},${acc}%\n`;
    });

    const blob = new Blob([csv], {type: 'text/csv'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `QuizHistory_${new Date().toISOString().slice(0,10)}.csv`;
    a.click();
};

document.addEventListener('DOMContentLoaded', buildProfile);
</script>

@endsection