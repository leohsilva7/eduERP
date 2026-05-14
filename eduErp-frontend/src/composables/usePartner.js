import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function usePartner() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/partners';
  const { token } = authToken();
  const message = ref('');
  const loading = ref(false);
  const partners = ref([]);
  let isActive = true;
  async function getAllPartners(pageSize, pageNumber) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=${pageSize}&page_number${pageNumber}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      partners.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getPartnerById(id) {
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
      partners.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createPartner(partnerFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(partnerFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Parceiro Adicionado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updatePartner(id, partnerFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(partnerFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Parceiro Atualizado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deletePartner(id) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Parceiro Deletado com Sucesso!';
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
    partners,
    getAllPartners,
    getPartnerById,
    createPartner,
    updatePartner,
    deletePartner,
  };
}
