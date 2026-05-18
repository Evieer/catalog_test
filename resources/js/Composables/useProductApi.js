import axios from 'axios'

export function useProductApi() {
  const fetchProducts = async (params = {}) => {
    const { data } = await axios.get('/api/products', { params })
    return data
  }

  const fetchProduct = async (id) => {
    const { data } = await axios.get(`/api/products/${id}`)
    return data.data
  }

  const createProduct = async (form) => {
    const { data } = await axios.post('/api/products', form)
    return data.data
  }

  const updateProduct = async (id, form) => {
    const { data } = await axios.put(`/api/products/${id}`, form)
    return data.data
  }

  const deleteProduct = async (id) => {
    await axios.delete(`/api/products/${id}`)
  }

  const fetchCategories = async () => {
    const { data } = await axios.get('/api/categories')
    return data.data
  }

  return { fetchProducts, fetchProduct, createProduct, updateProduct, deleteProduct, fetchCategories }
}
