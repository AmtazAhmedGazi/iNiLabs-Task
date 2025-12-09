<template>
  <div style="max-width: 500px; margin: 40px auto; font-family: Arial">
    <h2>Todo App</h2>

    <!-- Add Task Form -->
    <div style="margin-bottom: 20px">
      <input
        v-model="task_name"
        placeholder="Task Name"
        style="width: 100%; padding: 8px; margin-bottom: 10px"
      />

      <textarea
        v-model="task_description"
        placeholder="Task Description"
        style="width: 100%; padding: 8px; margin-bottom: 10px"
      ></textarea>

      <label style="display: flex; align-items: center">
        <input type="checkbox" v-model="status" />
        <span style="margin-left: 6px">Completed</span>
      </label>

      <button @click="addTask" style="margin-top: 10px">Add Task</button>
    </div>

    <hr />

    <!-- Task List -->
    <ul style="list-style: none; padding: 0">
      <li
        v-for="todo in todos"
        :key="todo.id"
        style="
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 8px;
          border-bottom: 1px solid #ccc;
        "
      >
        <div>
          <strong>{{ todo.task_name }}</strong>
          <br />
          <small>{{ todo.task_description }}</small>
          <br />
          <small
            >Status: <b>{{ todo.status }}</b></small
          >
        </div>

        <div style="display: flex; flex-direction: column; gap: 5px">
          <button @click="editTask(todo)">Edit</button>
          <button
            @click="deleteTask(todo.id)"
            style="margin-left: 5px; color: red"
          >
            Delete
          </button>
        </div>
      </li>
    </ul>

    <div v-if="editing" style="margin-top: 30px">
      <h3>Edit Task</h3>

      <input
        v-model="edit_name"
        style="width: 100%; padding: 8px; margin-bottom: 10px"
      />

      <textarea
        v-model="edit_desc"
        style="width: 100%; padding: 8px; margin-bottom: 10px"
      ></textarea>

      <label style="display: flex; align-items: center">
        <input type="checkbox" v-model="edit_status" />
        <span style="margin-left: 6px">Completed</span>
      </label>

      <button @click="updateTask">Update</button>
      <button @click="cancelEdit" style="margin-left: 6px">Cancel</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const API = "http://127.0.0.1:8000/api/todos";

const todos = ref([]);

// Add Form Data
const task_name = ref("");
const task_description = ref("");
const status = ref(false);

// Edit Mode Data
const editing = ref(false);
const edit_id = ref(null);
const edit_name = ref("");
const edit_desc = ref("");
const edit_status = ref(false);

// Fetch all tasks
const fetchTodos = async () => {
  const res = await axios.get(API);
  todos.value = res.data;
};

// Add new task
const addTask = async () => {
  if (!task_name.value) return alert("Task name required");

  await axios.post(API, {
    task_name: task_name.value,
    task_description: task_description.value,
    status: status.value ? "completed" : "not completed",
  });

  task_name.value = "";
  task_description.value = "";
  status.value = false;

  fetchTodos();
};

const deleteTask = async (id) => {
  await axios.delete(`${API}/${id}`);
  fetchTodos();
};

const editTask = (todo) => {
  editing.value = true;
  edit_id.value = todo.id;
  edit_name.value = todo.task_name;
  edit_desc.value = todo.task_description;
  edit_status.value = todo.status === "completed";
};

const cancelEdit = () => {
  editing.value = false;
};

const updateTask = async () => {
  await axios.put(`${API}/${edit_id.value}`, {
    task_name: edit_name.value,
    task_description: edit_desc.value,
    status: edit_status.value ? "completed" : "not completed",
  });

  editing.value = false;
  fetchTodos();
};

onMounted(fetchTodos);
</script>
