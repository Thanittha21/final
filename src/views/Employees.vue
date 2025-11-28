<template>
  <div class="container mt-4">
    <h2 class="mb-3">ตารางพนักงาน</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <button class="btn btn-primary" @click="openAddModal">เพิ่มพนักงาน</button>
    </div>

    <!-- ตารางพนักงาน -->
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
        <th>รูปภาพ</th>
          <th>ID</th>
          <th>ชื่อ</th>
          <th>นามสกุล</th>
          <th>ที่อยู่</th>
          <th>เบอร์โทร</th>
          
         
        </tr>
      </thead>

      <tbody>
        <tr v-for="emp in paginatedEmployees" :key="emp.emp_id">
            <td class="text-center">
            <img
              v-if="emp.image"
              :src="'http://localhost/final_67704660/api_php/uploads/' + emp.image"
              width="80"
              class="rounded"
            />
            <span v-else class="text-muted">ไม่มีรูป</span>
          </td>

          <td class="text-center">{{ emp.emp_id }}</td>
          <td>{{ emp.first_name }}</td>
          <td>{{ emp.last_name }}</td>
          <td>{{ emp.address }}</td>
          <td>{{ emp.phone }}</td>

        

          <td class="text-center">
            <button class="btn btn-warning btn-sm me-2" @click="openEditModal(emp)">
              แก้ไข
            </button>
            <button class="btn btn-danger btn-sm" @click="deleteEmployee(emp.emp_id)">
              ลบ
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Loading & Error -->
    <div v-if="loading" class="text-center"><p>กำลังโหลดข้อมูล...</p></div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <!-- Pagination -->
    <nav v-if="totalPages > 1" class="mt-3">
      <ul class="pagination justify-content-center">
        <li class="page-item" :class="{ disabled: currentPage === 1 }">
          <button class="page-link" @click="prevPage">ก่อนหน้า</button>
        </li>

        <li
          class="page-item"
          v-for="page in totalPages"
          :key="page"
          :class="{ active: currentPage === page }"
        >
          <button class="page-link" @click="goToPage(page)">{{ page }}</button>
        </li>

        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
          <button class="page-link" @click="nextPage">ถัดไป</button>
        </li>
      </ul>
    </nav>

    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog modal-md">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">
              {{ isEditMode ? "แก้ไขข้อมูลพนักงาน" : "เพิ่มพนักงานใหม่" }}
            </h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <div class="mb-3">
              <label class="form-label">รหัสพนักงาน</label>
              <input v-model="editForm.emp_id" type="text" class="form-control" required />
            </div>

            <div class="mb-3">
              <label class="form-label">ชื่อพนักงาน</label>
              <input v-model="editForm.first_name" type="text" class="form-control" required />
            </div>

            <div class="mb-3">
              <label class="form-label">นามสกุล</label>
              <input v-model="editForm.last_name" type="text" class="form-control" required />
            </div>

            <div class="mb-3">
              <label class="form-label">ที่อยู่</label>
              <input v-model="editForm.address" type="text" class="form-control" required />
            </div>

            <div class="mb-3">
              <label class="form-label">เบอร์โทร</label>
              <input v-model="editForm.phone" type="text" class="form-control" required />
            </div>

            <div class="mb-3">
              <label class="form-label">รูปภาพ</label>
              <input type="file" class="form-control" @change="handleFileUpload" accept="image/*" />

              <div v-if="isEditMode && editForm.image">
                <p class="mt-2">รูปเดิม:</p>
                <img
                  :src="'http://localhost/final_67704660/api_php/uploads/' + editForm.image"
                  width="100"
                  class="rounded"
                />
              </div>
            </div>

            <button class="btn btn-success w-100" @click="saveEmployee">
              {{ isEditMode ? "บันทึกการแก้ไข" : "บันทึกพนักงานใหม่" }}
            </button>

          </div>

        </div>
      </div>
    </div>

  </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";

export default {
  name: "EmployeeList",

  setup() {
    const employees = ref([]);
    const loading = ref(true);
    const error = ref(null);

    const editForm = ref({
      emp_id: "",
      first_name: "",
      last_name: "",
      address: "",
      phone: "",
      image: ""
    });

    const isEditMode = ref(false);
    const newImageFile = ref(null);
    let modalInstance = null;

    // Pagination
    const currentPage = ref(1);
    const itemsPerPage = ref(5);

    const totalPages = computed(() => Math.ceil(employees.value.length / itemsPerPage.value));

    const paginatedEmployees = computed(() => {
      const start = (currentPage.value - 1) * itemsPerPage.value;
      return employees.value.slice(start, start + itemsPerPage.value);
    });

    const goToPage = (page) => (currentPage.value = page);
    const nextPage = () => currentPage.value < totalPages.value && currentPage.value++;
    const prevPage = () => currentPage.value > 1 && currentPage.value--;

    // Load employee data
    const fetchEmployees = async () => {
      try {
        const res = await fetch("http://localhost/final_67704660/api_php/employees.php");
        const data = await res.json();
        employees.value = data.success ? data.data : [];
      } catch (err) {
        error.value = err.message;
      } finally {
        loading.value = false;
      }
    };

    // Open Modal (Add)
    const openAddModal = () => {
      isEditMode.value = false;

      editForm.value = {
        emp_id: "",
        first_name: "",
        last_name: "",
        address: "",
        phone: "",
        image: ""
      };

      const modalEl = document.getElementById("editModal");
      modalInstance = new bootstrap.Modal(modalEl);
      modalInstance.show();
    };

    // Open Modal (Edit)
    const openEditModal = (employee) => {
      isEditMode.value = true;
      editForm.value = { ...employee };

      const modalEl = document.getElementById("editModal");
      modalInstance = new bootstrap.Modal(modalEl);
      modalInstance.show();
    };

    // Upload File
    const handleFileUpload = (e) => {
      newImageFile.value = e.target.files[0];
    };

    // Save (Add / Update)
    const saveEmployee = async () => {
      const formData = new FormData();
      formData.append("action", isEditMode.value ? "update" : "add");

      for (const key in editForm.value) {
        formData.append(key, editForm.value[key]);
      }

      if (newImageFile.value) {
        formData.append("image", newImageFile.value);
      }

      try {
        const res = await fetch("http://localhost/final_67704660/api_php/employees.php", {
          method: "POST",
          body: formData
        });

        const result = await res.json();

        if (result.success) {
          alert(result.message);
          fetchEmployees();
          modalInstance.hide();
        } else {
          alert(result.message || "เกิดข้อผิดพลาด");
        }
      } catch (err) {
        alert("Error: " + err.message);
      }
    };

    // Delete Employee
    const deleteEmployee = async (id) => {
      if (!confirm("คุณต้องการลบพนักงานนี้หรือไม่?")) return;

      const form = new FormData();
      form.append("action", "delete");
      form.append("emp_id", id);

      try {
        const res = await fetch("http://localhost/final_67704660/api_php/employees.php", {
          method: "POST",
          body: form
        });

        const result = await res.json();

        if (result.success) {
          alert(result.message);
          fetchEmployees();
        } else {
          alert(result.message);
        }
      } catch (err) {
        alert("Error: " + err.message);
      }
    };

    onMounted(fetchEmployees);

    return {
      employees,
      loading,
      error,
      paginatedEmployees,
      totalPages,
      currentPage,
      nextPage,
      prevPage,
      goToPage,
      editForm,
      openAddModal,
      openEditModal,
      handleFileUpload,
      saveEmployee,
      deleteEmployee,
      isEditMode
    };
  }
};
</script>

<style scoped>
.rounded {
  border-radius: 8px;
}
</style>