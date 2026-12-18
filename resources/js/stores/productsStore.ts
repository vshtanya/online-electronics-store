import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { api } from '@/utils/api'

export interface Product {
  id: number
  name: string
  category: string
  specs: string
  price: string
  stock: number
  sold: number
  image: string
}

export interface Category {
  id: number
  name: string
  slug: string
}

export type ProductForm = Pick<Product, 'name' | 'category' | 'specs' | 'price' | 'stock' | 'image'>

export const useProductsStore = defineStore('products', () => {
  const products = ref<Product[]>([])
  const categories = ref<Category[]>([])
  const loading = ref(false)

  const fetchProducts = async () => {
    loading.value = true
    try {
      const all: Product[] = []
      let page = 1
      let lastPage = 1
      do {
        const res = await api(`/products?per_page=100&page=${page}`)
        all.push(...res.data)
        lastPage = res.last_page
        page++
      } while (page <= lastPage)
      products.value = all
    } catch (e) {
      console.error('Не удалось загрузить товары', e)
    } finally {
      loading.value = false
    }
  }

  const fetchCategories = async () => {
    try {
      categories.value = await api('/categories')
    } catch (e) {
      console.error('Не удалось загрузить категории', e)
    }
  }

  fetchProducts()
  fetchCategories()

  const totalProducts = computed(() => products.value.length)
  const totalStock = computed(() => products.value.reduce((sum, p) => sum + p.stock, 0))
  const totalSold = computed(() => products.value.reduce((sum, p) => sum + p.sold, 0))

  const getProductsByCategory = (category: string) => {
    return products.value.filter((p) => p.category === category)
  }

  const toPayload = (p: ProductForm) => ({
    category_id: categories.value.find((c) => c.name === p.category)?.id,
    name: p.name,
    specs: p.specs,
    price: p.price,
    stock: p.stock,
    image: p.image,
  })

  const addProduct = async (product: ProductForm) => {
    await api('/admin/products', { method: 'POST', body: toPayload(product) })
    await fetchProducts()
  }

  const updateProduct = async (id: number, product: ProductForm) => {
    await api(`/admin/products/${id}`, { method: 'PUT', body: toPayload(product) })
    await fetchProducts()
  }

  const deleteProduct = async (id: number) => {
    await api(`/admin/products/${id}`, { method: 'DELETE' })
    await fetchProducts()
  }

  return {
    products,
    categories,
    loading,
    fetchProducts,
    fetchCategories,
    totalProducts,
    totalStock,
    totalSold,
    getProductsByCategory,
    addProduct,
    updateProduct,
    deleteProduct,
  }
})
