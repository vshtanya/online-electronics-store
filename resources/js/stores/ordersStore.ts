import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { api, getToken } from '@/utils/api'
import { useProductsStore } from '@/stores/productsStore'

export interface OrderItem {
  id: number
  name: string
  category: string
  price: number
  quantity: number
  image: string
}

export interface Order {
  id: string
  date: string
  time: string
  customer: {
    firstName: string
    lastName: string
    email: string
    phone: string
    address: string
  }
  items: OrderItem[]
  total: number
  status: 'processing' | 'shipped' | 'delivered' | 'cancelled'
  statusClass: string
}

export interface Customer {
  id: number
  name: string
  email: string
  phone: string
  orders: number
  totalSpent: number
  registered: string
}

export const useOrdersStore = defineStore('orders', () => {
  const orders = ref<Order[]>([])
  const customers = ref<Customer[]>([])

  const totalOrders = computed(() => orders.value.length)

  const totalRevenue = computed(() => {
    return orders.value.filter((o) => o.status === 'delivered').reduce((sum, o) => sum + o.total, 0)
  })

  const monthlyRevenue = computed(() => {
    const now = new Date()
    const currentMonth = now.getMonth()
    const currentYear = now.getFullYear()

    return orders.value
      .filter((o) => {
        const parts = o.date.split('.')
        const month = Number(parts[1]) - 1
        const year = Number(parts[2])
        return month === currentMonth && year === currentYear && o.status === 'delivered'
      })
      .reduce((sum, o) => sum + o.total, 0)
  })

  const recentOrders = computed(() => {
    return orders.value.slice(0, 5)
  })

  const getStatusClass = (status: string): string => {
    switch (status) {
      case 'delivered':
        return 'bg-green-100 text-green-700'
      case 'shipped':
        return 'bg-yellow-100 text-yellow-700'
      case 'processing':
        return 'bg-blue-100 text-blue-700'
      case 'cancelled':
        return 'bg-red-100 text-red-700'
      default:
        return 'bg-gray-100 text-gray-700'
    }
  }

  const dbId = (id: string) => Number(id.replace('#', ''))

  const mapOrder = (raw: Omit<Order, 'statusClass'>): Order => ({
    ...raw,
    statusClass: getStatusClass(raw.status),
  })

  const fetchOrders = async () => {
    if (!getToken()) {
      orders.value = []
      return
    }
    try {
      const isAdmin = localStorage.getItem('userRole') === 'admin'
      const res = await api(isAdmin ? '/admin/orders' : '/orders')
      orders.value = res.data.map(mapOrder)
    } catch (e) {
      console.error('Не удалось загрузить заказы', e)
    }
  }

  const fetchCustomers = async () => {
    try {
      customers.value = await api('/admin/customers')
    } catch (e) {
      console.error('Не удалось загрузить клиентов', e)
    }
  }

  const addOrder = async (orderData: Omit<Order, 'id' | 'date' | 'time' | 'status' | 'statusClass'>) => {
    const now = new Date()

    const data = await api('/orders', {
      method: 'POST',
      body: {
        first_name: orderData.customer.firstName,
        last_name: orderData.customer.lastName,
        email: orderData.customer.email,
        phone: orderData.customer.phone,
        address: orderData.customer.address,
        items: orderData.items.map((item) => ({
          id: item.id,
          name: item.name,
          price: item.price,
          quantity: item.quantity,
        })),
      },
    })

    const newOrder: Order = {
      ...orderData,
      id: `#${data.order.id}`,
      date: now.toLocaleDateString('ru-RU'),
      time: now.toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' }),
      status: 'processing',
      statusClass: getStatusClass('processing'),
    }

    orders.value.unshift(newOrder)
    return newOrder
  }

  const updateOrderStatus = async (orderId: string, status: Order['status']) => {
    await api(`/admin/orders/${dbId(orderId)}`, { method: 'PATCH', body: { status } })

    const order = orders.value.find((o) => o.id === orderId)
    if (order) {
      order.status = status
      order.statusClass = getStatusClass(status)
    }

    await useProductsStore().fetchProducts()
  }

  const deleteOrder = async (orderId: string) => {
    await api(`/admin/orders/${dbId(orderId)}`, { method: 'DELETE' })
    orders.value = orders.value.filter((o) => o.id !== orderId)
  }

  const getUniqueCustomers = computed(() => {
    const emails = new Set(orders.value.map((o) => o.customer.email))
    return emails.size
  })

  const getCustomers = computed(() => customers.value)

  return {
    orders,
    totalOrders,
    totalRevenue,
    monthlyRevenue,
    recentOrders,
    fetchOrders,
    fetchCustomers,
    addOrder,
    updateOrderStatus,
    deleteOrder,
    getUniqueCustomers,
    getCustomers,
  }
})
