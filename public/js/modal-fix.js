// Ensure Bootstrap modal is properly initialized and centered
document.addEventListener("DOMContentLoaded", () => {
    // Fix for modal backdrop and scrolling issues
    const fixModal = () => {
      const modalElement = document.getElementById("modalCurso")
      if (!modalElement) return
  
      // Create a new modal instance with proper options
      const modalInstance = new bootstrap.Modal(modalElement, {
        backdrop: true,
        keyboard: true,
        focus: true,
      })
  
      // Override the existing click handler
      const modalButton = document.querySelector('[data-bs-target="#modalCurso"]')
      if (modalButton) {
        modalButton.addEventListener("click", (e) => {
          e.preventDefault()
          modalInstance.show()
        })
      }
  
      // Fix z-index issues
      modalElement.addEventListener("show.bs.modal", () => {
        setTimeout(() => {
          const backdrop = document.querySelector(".modal-backdrop")
          if (backdrop) {
            backdrop.style.zIndex = "1040"
          }
          modalElement.style.zIndex = "1050"
        }, 0)
      })
    }
  
    // Run the fix
    fixModal()
  })
  
  