export default {
  mounted(el, binding) {
    const permissions = JSON.parse(localStorage.getItem('permissions') || '[]')
    if (!permissions.includes(binding.value)) {
      el.remove()
    }
  }
}
