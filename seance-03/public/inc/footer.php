<footer class="position-fixed bottom-0 w-100">
    <p class="text-center fw-light">© 2026 ITUniversity</p>
</footer>
<script>
    const setTheme = theme => document.documentElement.setAttribute('data-bs-theme', theme)
    let isDark = false
    const toggleTheme = () => {
        if (isDark) {
            isDark = false
            setTheme("light")
            return;
        }
        isDark = true
        setTheme("dark")
    }

    const theme_button = document.getElementById("theme")    
    theme_button.addEventListener("click", toggleTheme)
</script>