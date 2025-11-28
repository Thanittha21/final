<template>
  <div class="container mt-4">

    <h2 class="text-center mb-4">พนักงาน</h2>

    <div class="row g-4">
      <div
        class="col-12 col-sm-6 col-md-4"
        v-for="emp in employees"
        :key="emp.emp_id"
      >
        <div class="card employee-card shadow-sm">

          <div class="image-wrapper">
            <img 
              :src="imageUrl(emp.image)" 
              class="employee-img" 
              alt="employee photo" 
            />
          </div>

          <div class="card-body">
            <h5 class="emp-name">
              {{ emp.first_name }} {{ emp.last_name }}
            </h5>

            <p class="emp-info"><strong>ID:</strong> {{ emp.emp_id }}</p>
            <p class="emp-info"><strong>ที่อยู่:</strong> {{ emp.address }}</p>
            <p class="emp-info"><strong>เบอร์โทร:</strong> {{ emp.phone }}</p>
          </div>

        </div>
      </div>
    </div>

    <p v-if="loading" class="text-center mt-4">กำลังโหลดข้อมูล...</p>
    <p v-if="error" class="text-danger text-center mt-4">{{ error }}</p>

  </div>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
  name: "EmployeeShow",

  setup() {
    const employees = ref([]);
    const loading = ref(true);
    const error = ref(null);

    // สร้าง URL รูปภาพ
    const imageUrl = (img) => {
      if (!img) {
        return "https://via.placeholder.com/400x280?text=No+Image";
      }
      return `http://localhost/final_67704660/api_php/uploads/${img}`;
    };

    const fetchEmployees = async () => {
      try {
        const res = await fetch(
          "http://localhost/final_67704660/api_php/employees.php"
        );
        const data = await res.json();

        if (data.success) {
          employees.value = data.data;
        } else {
          error.value = data.message;
        }

      } catch (err) {
        error.value = err.message;
      }

      loading.value = false;
    };

    onMounted(fetchEmployees);

    return {
      employees,
      loading,
      error,
      imageUrl
    };
  }
};
</script>

<style scoped>
.employee-card {
  border-radius: 14px;
  overflow: hidden;
  transition: 0.3s;
  background: white;
}

.employee-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 22px rgba(0, 0, 0, 0.15);
}

.image-wrapper {
  width: 100%;
  height: 280px; /* ความสูงภาพ */
  overflow: hidden;
}

.employee-img {
  width: 100%;
  height: 100%;
  object-fit: cover; /* ให้รูปแสดงเต็มสวย */
  transition: 0.3s;
}

.employee-card:hover .employee-img {
  transform: scale(1.05); /* ซูมตอน hover */
}

.emp-name {
  font-size: 18px;
  font-weight: 700;
  margin-bottom: 10px;
}

.emp-info {
  margin: 3px 0;
  font-size: 14px;
}
</style>