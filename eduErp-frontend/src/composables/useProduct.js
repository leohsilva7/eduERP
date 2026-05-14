import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useProduct() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/products';
  const { token } = authToken();
  const loading = ref(false);
  const message = ref('');
  const products = ref([]);
  let isActive = true;
  async function getAllProducts(pageSize, pageNumber) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=${pageSize}&${pageNumber}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      products.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getProductById(id) {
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
      products.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function createProduct(productFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(productFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Produto Adicionado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updateProduct(id, productFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(productFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Produto Atualizado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deleteProduct(id) {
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
      message.value = 'Produto Deletado com Sucesso!';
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
    products,
    getAllProducts,
    getProductById,
    createProduct,
    updateProduct,
    deleteProduct,
  };
}
