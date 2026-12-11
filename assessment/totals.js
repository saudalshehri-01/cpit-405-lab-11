// Saud Alshehri | Student ID 2339287 | CPIT-405
const load = document.querySelector('#load');
const message = document.querySelector('#message');
const totals = document.querySelector('#totals');

load.addEventListener('click', async () => {
  message.textContent = 'Loading…';
  try {
    const response = await fetch('totals.php');
    if (!response.ok) throw new Error('Could not load totals.');
    const data = await response.json();
    console.log(data);
    totals.textContent = Object.entries(data)
      .map(([name, total]) => name + ': ' + total)
      .join('\n');
    message.textContent = '';
  } catch (error) {
    message.textContent = error.message;
  }
});
