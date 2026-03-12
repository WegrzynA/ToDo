document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("taskForm");
  const columns = {
    praca: document.getElementById("praca"),
    dom: document.getElementById("dom"),
    studia: document.getElementById("studia"),
  };

  const loadTasks = () => {
    fetch("tasks.json")
      .then(res => res.json())
      .then(data => {
        // Czyœcimy kolumny
        Object.values(columns).forEach(col => (col.innerHTML = ""));
        
        data.forEach(({ id, title, description, category, done }) => {
          const task = document.createElement("div");
          task.className = "task";
          task.innerHTML = `
            <div class="task-left">
              <div class="status-dot ${done ? "done" : ""}" data-id="${id}"></div>
              <div>
                <strong>${title}</strong><br>
                <small>${description}</small>
              </div>
            </div>
            <button class="delete-btn" data-id="${id}">Kosz</button>
          `;
          columns[category]?.appendChild(task);
        });
      });
  };

  const sendJSON = (url, data) =>
    fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data),
    }).then(loadTasks);

  document.body.addEventListener("click", e => {
    const id = e.target.dataset.id;
    if (e.target.classList.contains("status-dot")) {
      sendJSON("toggle_task.php", { id });
    }
    if (e.target.classList.contains("delete-btn")) {
      sendJSON("delete_task.php", { id });
    }
  });

  form.addEventListener("submit", e => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    sendJSON("add_task.php", data).then(() => form.reset());
  });

  loadTasks();
});
