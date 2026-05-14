import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useMovement() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/movements';
  const loading = ref(false);
  const message = ref('');
  const movements = ref([]);
  const { token } = authToken();
  let isActive = true;
  async function getAllMovements(pageSize, pageNumber) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=${pageSize}&page_number=${pageNumber}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      movements.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getMovementById(id) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      movements.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createMovement(movementFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(movementFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Movimentação de Estoque Adicionada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }

  async function updateMovement(id, movementFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(movementFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Movimentação de Estoque Atualizada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deleteMovement(id) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Movimentação Deletada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    isActive = false;
  });
  return {
    loading,
    message,
    movements,
    getAllMovements,
    getMovementById,
    createMovement,
    updateMovement,
    deleteMovement,
  };
}
