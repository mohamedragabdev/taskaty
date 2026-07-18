import Echo from "laravel-echo";
import "./app.js";

const userId = window.userId;

console.log("userId:", userId);
window.Echo.private(`userTasks.${userId}`).listen(".task.status", (event) => {
    const statusField = document.getElementById(`status-${event.taskId}`);
    let status = event.status;
    console.log("statusIs", status);
    statusField.textContent = status;
});
