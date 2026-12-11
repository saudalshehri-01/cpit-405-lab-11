// Saud Alshehri | Student ID 2339287 | CPIT-405
const form = document.querySelector('#task-form');
const titleInput = document.querySelector('#title');
const search = document.querySelector('#search');
const list = document.querySelector('#tasks');
const message = document.querySelector('#message');
const api = form.getAttribute('action') || 'controllers/tasks.php';
let tasks = [];
let busy = false;

function renderTasks() {
  const query = search.value.trim().toLowerCase();
  const matches = tasks.filter(task => task.title.toLowerCase().includes(query));
  list.replaceChildren();

  if (matches.length === 0) {
    const item = document.createElement('li');
    item.textContent = query ? 'No tasks match your search.' : 'No tasks yet.';
    list.append(item);
  }

  for (const task of matches) {
    const item = document.createElement('li');
    const title = document.createElement('h3');
    const description = document.createElement('p');
    const status = document.createElement('span');
    const actions = document.createElement('div');
    const toggle = document.createElement('button');
    const remove = document.createElement('button');
    const next = task.status === 'Completed' ? 'Pending' : 'Completed';

    title.textContent = '#' + task.id + ' ' + task.title;
    description.textContent = task.description;
    status.textContent = task.status;
    status.className = 'status ' + task.status.toLowerCase();
    actions.className = 'actions';
    toggle.textContent = 'Mark ' + next.toLowerCase();
    toggle.disabled = busy;
    toggle.onclick = () => updateTasks({ action: 'status', id: task.id, status: next });
    remove.textContent = 'Delete';
    remove.className = 'delete';
    remove.disabled = busy;
    remove.onclick = () => {
      if (confirm('Delete "' + task.title + '"?')) {
        updateTasks({ action: 'delete', id: task.id });
      }
    };

    actions.append(toggle, remove);
    item.append(title);
    if (task.description) item.append(description);
    item.append(status, actions);
    list.append(item);
  }
}

async function updateTasks(data) {
  if (busy) return;
  busy = true;
  form.querySelector('button').disabled = true;
  renderTasks();
  message.textContent = data ? 'Saving…' : 'Loading…';
  try {
    const options = data ? { method: 'POST', body: new URLSearchParams(data) } : {};
    const response = await fetch(api, options);
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'Request failed.');
    tasks = result.tasks;
    if (data?.action === 'add') form.reset();
    message.textContent = data ? 'Changes saved.' : '';
  } catch (error) {
    message.textContent = 'Unable to update tasks. ' + error.message;
  } finally {
    busy = false;
    form.querySelector('button').disabled = false;
    renderTasks();
  }
}

titleInput.addEventListener('input', () => titleInput.setCustomValidity(''));
form.addEventListener('submit', event => {
  event.preventDefault();
  const title = titleInput.value.trim();
  if (!title) {
    titleInput.setCustomValidity('Enter a task title.');
    titleInput.reportValidity();
    return;
  }
  updateTasks({ action: 'add', title, description: form.elements.description.value });
});
search.addEventListener('input', renderTasks);
updateTasks();

