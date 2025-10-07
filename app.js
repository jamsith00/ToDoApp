const taskList = document.getElementById('taskList');
const addBtn = document.getElementById('addBtn');

async function fetchTasks(){
    const res = await fetch('backend/api/tasks.php');
    const data = await res.json();
    taskList.innerHTML = '';

    data.forEach(task=>{
        const div = document.createElement('div');
        div.classList.add('task'); // Add CSS class

        const details = document.createElement('div');
        details.classList.add('task-details');

        const h3 = document.createElement('h3');
        h3.textContent = task.title;
        const p = document.createElement('p');
        p.textContent = task.description;

        details.appendChild(h3);
        details.appendChild(p);

        const btn = document.createElement('button');
        btn.textContent = 'Done';
        btn.onclick = () => markDone(task.id);

        div.appendChild(details);
        div.appendChild(btn);

        // Apply completed style if done
        if(task.status == 1) div.classList.add('done');

        taskList.appendChild(div);
    });
}

addBtn.addEventListener('click', async ()=>{
    const title = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();

    if(title === '' || description === ''){
        alert('Please complete all fields');
        return;
    }

    try {
        const res = await fetch('backend/api/tasks.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({title, description})
        });
        const data = await res.json();

        // ✅ Show alert only if backend returns success
        if(data.status === 'success'){
            alert('Task added successfully'); // THIS ALERT WILL SHOW NOW
            document.getElementById('title').value = '';
            document.getElementById('description').value = '';
            fetchTasks();
        } else {
            alert(data.message); // show backend error if any
        }
    } catch(err){
        alert('Error connecting to server');
        console.error(err);
    }
});

async function markDone(id){
    try {
        const res = await fetch('backend/api/tasks.php', {
            method:'PATCH',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({id})
        });
        const data = await res.json();
        if(data.status === 'success'){
            alert('Task marked as done'); // Show success alert
            fetchTasks();
        } else {
            alert(data.message);
        }
    } catch(err){
        alert('Error connecting to server');
        console.error(err);
    }
}

// Load tasks on page load
fetchTasks();
