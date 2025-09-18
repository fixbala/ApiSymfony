<!-- frontend/src/components/BooksList.vue -->
<template>
  <div class="books-container">
    <h1>Catálogo de Libros</h1>
    
    <button @click="fetchBooks" class="refresh-button">
      {{ loading ? 'Cargando...' : 'Refrescar Lista' }}
    </button>
    
    <div v-if="error" class="error-message">
      {{ error }}
    </div>
    
    <div v-else-if="loading" class="loading">
      Cargando libros...
    </div>
    
    <div v-else-if="books.length === 0" class="no-books">
      No se encontraron libros.
    </div>
    
    <ul v-else class="books-list">
      <li v-for="book in books" :key="book.title" class="book-item">
        <h2>{{ book.title }}</h2>
        <p><strong>Autor:</strong> {{ book.author }}</p>
        <p><strong>Año de publicación:</strong> {{ book.published_year }}</p>
        <p>
          <strong>Calificación promedio:</strong> 
          <span v-if="book.average_rating !== null">
            {{ book.average_rating }} / 5
          </span>
          <span v-else>Sin calificaciones</span>
        </p>
      </li>
    </ul>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
  name: 'BooksList',
  setup() {
    const books = ref([]);
    const loading = ref(false);
    const error = ref(null);
    
    // URL de la API - ajustar según el entorno
    const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000';
    
    const fetchBooks = async () => {
      loading.value = true;
      error.value = null;
      
      try {
        const response = await axios.get(`${API_BASE_URL}/api/books`);
        books.value = response.data;
      } catch (err) {
        console.error('Error fetching books:', err);
        error.value = 'Error al cargar los libros. Por favor, verifica que el servidor esté ejecutándose.';
      } finally {
        loading.value = false;
      }
    };
    
    // Cargar libros al montar el componente
    onMounted(() => {
      fetchBooks();
    });
    
    return {
      books,
      loading,
      error,
      fetchBooks
    };
  }
};
</script>

<style scoped>
.books-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.refresh-button {
  background-color: #4CAF50;
  border: none;
  color: white;
  padding: 10px 15px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 10px 0;
  cursor: pointer;
  border-radius: 4px;
}

.refresh-button:hover {
  background-color: #45a049;
}

.refresh-button:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}

.books-list {
  list-style-type: none;
  padding: 0;
}

.book-item {
  background-color: #f9f9f9;
  border: 1px solid #ddd;
  border-radius: 4px;
  padding: 15px;
  margin-bottom: 15px;
}

.book-item h2 {
  margin-top: 0;
  color: #333;
}

.error-message {
  color: #d32f2f;
  background-color: #ffebee;
  padding: 15px;
  border-radius: 4px;
  border: 1px solid #d32f2f;
}

.loading, .no-books {
  text-align: center;
  padding: 20px;
  color: #666;
}
</style>