<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>To Do List</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-400 via-pink-300 to-blue-300">
  <div class="w-full max-w-md p-8 rounded-2xl shadow-2xl bg-white/20 backdrop-blur-lg border border-white/30 drop-shadow-lg">
    <h1 class="text-4xl font-extrabold mb-8 text-center text-white drop-shadow flex items-center justify-center gap-3">
      <i class="fa-solid fa-clipboard-list"></i>
      To Do List
      <span class="text-yellow-300 animate-bounce"><i class="fa-solid fa-star"></i></span>
    </h1>
    <!-- 날짜 선택 옵션 -->
    <div class="flex flex-col items-end mb-2">
      <div class="flex items-center gap-2 mb-2">
        <button id="date-prev" class="p-2 rounded-full bg-white/40 hover:bg-purple-200 transition text-purple-500"><i class="fa-solid fa-chevron-left"></i></button>
        <span id="todo-date" class="font-semibold text-purple-700 bg-white/60 px-4 py-1 rounded-lg shadow">2024-06-08</span>
        <button id="date-next" class="p-2 rounded-full bg-white/40 hover:bg-purple-200 transition text-purple-500"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>
    <!-- 캘린더 영역 -->
    <div id="calendar" class="mb-6"></div>
    <!-- 인풋 필드와 버튼 -->
    <div class="mb-6 flex gap-2">
      <input
        id="todo-input"
        type="text"
        placeholder="할 일을 입력하세요"
        class="flex-1 px-4 py-3 rounded-xl border-none bg-white/40 placeholder:text-purple-400 text-purple-700 font-medium focus:outline-none focus:ring-2 focus:ring-purple-300 backdrop-blur"
      />
      <button id="add-btn" class="px-4 py-3 rounded-xl bg-purple-400 text-white font-bold shadow hover:bg-purple-500 transition text-xl flex items-center justify-center">
        <i class="fa-solid fa-plus"></i>
      </button>
    </div>
    <ul id="todo-list" class="space-y-4">
      <!-- 할 일 목록이 JS로 렌더링됨 -->
    </ul>
  </div>
  <script>
const dateSpan = document.getElementById('todo-date');
const prevBtn = document.getElementById('date-prev');
const nextBtn = document.getElementById('date-next');
const todoInput = document.getElementById('todo-input');
const addBtn = document.getElementById('add-btn');
const todoList = document.getElementById('todo-list');
const calendarDiv = document.getElementById('calendar');

let currentDate = new Date();
function formatDate(date) {
  return date.toISOString().slice(0, 10);
}
function renderDate() {
  dateSpan.textContent = formatDate(currentDate);
}
function getTodos(dateStr) {
  const data = JSON.parse(localStorage.getItem('todos') || '{}');
  return data[dateStr] || [];
}
function setTodos(dateStr, todos) {
  const data = JSON.parse(localStorage.getItem('todos') || '{}');
  data[dateStr] = todos;
  localStorage.setItem('todos', JSON.stringify(data));
}
function renderTodos() {
  const dateStr = formatDate(currentDate);
  const todos = getTodos(dateStr);
  todoList.innerHTML = '';
  todos.forEach((todo, idx) => {
    const li = document.createElement('li');
    li.className = "flex items-center justify-between p-4 rounded-xl bg-white/40 backdrop-blur border border-white/30";
    li.innerHTML = `
      <div class="flex items-center gap-2">
        <input type="checkbox" class="mr-2 accent-purple-400" ${todo.done ? 'checked' : ''} data-idx="${idx}" />
        <span class="text-purple-800 font-semibold ${todo.done ? 'line-through opacity-50' : ''}">${todo.text}</span>
        <span class="text-pink-400"><i class="fa-solid fa-heart"></i></span>
      </div>
      <button class="text-pink-400 hover:text-red-400 transition font-bold text-lg" data-del="${idx}">
        <i class="fa-solid fa-trash"></i>
      </button>
    `;
    todoList.appendChild(li);
  });
}
function addTodo() {
  const text = todoInput.value.trim();
  if (!text) return;
  const dateStr = formatDate(currentDate);
  const todos = getTodos(dateStr);
  todos.push({ text, done: false });
  setTodos(dateStr, todos);
  todoInput.value = '';
  renderTodos();
  renderCalendar();
}
function changeDate(diff) {
  currentDate.setDate(currentDate.getDate() + diff);
  renderDate();
  renderTodos();
  renderCalendar();
}
function handleListClick(e) {
  if (e.target.closest('button[data-del]')) {
    const idx = e.target.closest('button[data-del]').dataset.del;
    const dateStr = formatDate(currentDate);
    const todos = getTodos(dateStr);
    todos.splice(idx, 1);
    setTodos(dateStr, todos);
    renderTodos();
    renderCalendar();
  }
  if (e.target.matches('input[type=checkbox][data-idx]')) {
    const idx = e.target.dataset.idx;
    const dateStr = formatDate(currentDate);
    const todos = getTodos(dateStr);
    todos[idx].done = e.target.checked;
    setTodos(dateStr, todos);
    renderTodos();
    renderCalendar();
  }
}

// 캘린더 렌더링
function renderCalendar() {
  const year = currentDate.getFullYear();
  const month = currentDate.getMonth();
  const today = new Date();
  const todayStr = formatDate(today);
  const selectedStr = formatDate(currentDate);
  const firstDay = new Date(year, month, 1);
  const lastDay = new Date(year, month + 1, 0);
  const startDay = firstDay.getDay();
  const totalDays = lastDay.getDate();
  const data = JSON.parse(localStorage.getItem('todos') || '{}');

  let html = '<div class="bg-white/40 rounded-xl p-4 mb-2 shadow flex flex-col items-center">';
  html += `<div class="flex justify-between w-full mb-2 text-purple-700 font-bold">
    <span>${year}년 ${month + 1}월</span>
    <span class="text-xs text-purple-400">할 일 개수: <span id="month-todo-count"></span></span>
  </div>`;
  html += '<div class="grid grid-cols-7 gap-1 w-full text-center">';
  // 요일 헤더
  ['일','월','화','수','목','금','토'].forEach(d => {
    html += `<div class="font-semibold text-xs text-purple-400">${d}</div>`;
  });
  // 빈칸
  for (let i = 0; i < startDay; i++) html += '<div></div>';
  // 날짜
  let monthTodoCount = 0;
  for (let d = 1; d <= totalDays; d++) {
    const dateObj = new Date(Date.UTC(year, month, d));
    const dateStr = formatDate(dateObj);
    const todos = data[dateStr] || [];
    monthTodoCount += todos.length;
    let cellClass = "cursor-pointer flex flex-col items-center justify-center py-1 rounded-full transition relative ";
    let badge = '';
    if (todos.length > 0) {
      badge = `<span class='absolute -bottom-1 right-1 bg-pink-400 text-white text-[10px] rounded-full px-1 min-w-[18px]'>${todos.length}</span>`;
    }
    if (dateStr === todayStr && dateStr === selectedStr) {
      cellClass += "bg-gradient-to-br from-purple-500 to-pink-400 text-white border-4 border-yellow-300 shadow-lg font-bold scale-110";
      badge += `<span class='absolute -top-2 left-1 bg-yellow-300 text-purple-800 text-[10px] rounded-full px-1'>오늘/선택</span>`;
    } else if (dateStr === todayStr) {
      cellClass += "bg-purple-500 text-white border-2 border-white shadow font-bold";
      badge += `<span class='absolute -top-2 left-1 bg-yellow-300 text-purple-800 text-[10px] rounded-full px-1'>오늘</span>`;
    } else if (dateStr === selectedStr) {
      cellClass += "border-2 border-pink-400 bg-white/80 text-purple-700 font-bold scale-105";
      badge += `<span class='absolute -top-2 left-1 bg-pink-400 text-white text-[10px] rounded-full px-1'>선택</span>`;
    } else {
      cellClass += "hover:bg-purple-100 text-purple-700";
    }
    html += `<div class="${cellClass}" data-date="${dateStr}">
      <span>${d}</span>
      ${badge}
    </div>`;
  }
  html += '</div></div>';
  calendarDiv.innerHTML = html;
  // 월 전체 할 일 개수 표시
  document.getElementById('month-todo-count').textContent = monthTodoCount;
  // 날짜 클릭 이벤트
  calendarDiv.querySelectorAll('[data-date]').forEach(el => {
    el.onclick = () => {
      currentDate = new Date(el.dataset.date);
      renderDate();
      renderTodos();
      renderCalendar();
    };
  });
}

// 이벤트 연결
addBtn.addEventListener('click', addTodo);
todoInput.addEventListener('keydown', e => { if (e.key === 'Enter') addTodo(); });
prevBtn.addEventListener('click', () => changeDate(-1));
nextBtn.addEventListener('click', () => changeDate(1));
todoList.addEventListener('click', handleListClick);

// 초기 렌더링
renderDate();
renderTodos();
renderCalendar();
  </script>
</body>
</html>
