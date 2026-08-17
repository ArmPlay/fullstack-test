export default defineNuxtRouteMiddleware((to) => {
  if (to.path === '/') {
    return navigateTo('/invoices', {
      replace: true,
    })
  }
})
