import { defineStore } from 'pinia';
import { ref } from 'vue';
import contactsApi from '../api/contacts';

export const useContactsStore = defineStore('contacts', () => {
  const contacts = ref([]);
  const contact = ref(null);
  const loading = ref(false);
  const error = ref(null);

  async function fetchContacts(params = {}) {
    loading.value = true;
    error.value = null;
    try {
      const response = await contactsApi.index(params);
      contacts.value = response.data.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function fetchContact(id) {
    loading.value = true;
    error.value = null;
    try {
      const response = await contactsApi.show(id);
      contact.value = response.data.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function createContact(data) {
    loading.value = true;
    error.value = null;
    try {
      const response = await contactsApi.store(data);
      contacts.value.push(response.data.data);
      return response.data.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function updateContact(id, data) {
    loading.value = true;
    error.value = null;
    try {
      const response = await contactsApi.update(id, data);
      const index = contacts.value.findIndex(c => c.id === id);
      if (index !== -1) {
        contacts.value[index] = response.data.data;
      }
      return response.data.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  }

  async function deleteContact(id) {
    loading.value = true;
    error.value = null;
    try {
      await contactsApi.destroy(id);
      contacts.value = contacts.value.filter(c => c.id !== id);
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  }

  return {
    contacts,
    contact,
    loading,
    error,
    fetchContacts,
    fetchContact,
    createContact,
    updateContact,
    deleteContact,
  };
});
