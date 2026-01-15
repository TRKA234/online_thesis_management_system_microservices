package main

import (
	"log"
	"net/http"
	"os"

	"auth-service/controller"
	"auth-service/database"
	"auth-service/middleware"
	"auth-service/repository"
	"auth-service/service"

	"github.com/gin-gonic/gin"
	"github.com/joho/godotenv"
)

func main() {
	// Load environment variables
	if err := godotenv.Load(); err != nil {
		log.Println("No .env file found, using environment variables")
	}

	// Connect to database
	if err := database.Connect(); err != nil {
		log.Fatal("Failed to connect to database:", err)
	}

	// Initialize repositories
	userRepo := repository.NewUserRepository(database.DB)

	// Initialize services
	authService := service.NewAuthService(userRepo)

	// Initialize controllers
	authController := controller.NewAuthController(authService)

	// Setup router
	router := gin.Default()

	// Health check
	router.GET("/health", func(c *gin.Context) {
		c.JSON(200, gin.H{"status": "ok"})
	})

	// Web UI routes
	router.GET("/web", func(c *gin.Context) {
		html := `<!DOCTYPE html>
<html>
<head>
    <title>Auth Service - User Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #333; }
        .user-list { margin-top: 20px; }
        .user-item { border: 1px solid #ddd; padding: 10px; margin: 5px 0; border-radius: 5px; }
        .role { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Auth Service - User Management</h1>
        <p>Service Status: <span style="color: green;">Running</span></p>
        <div class="user-list">
            <h2>Registered Users</h2>
            <div id="users">Loading...</div>
        </div>
    </div>
    <script>
        async function loadUsers() {
            try {
                const response = await fetch('/api/auth/web/users');
                const data = await response.json();
                if (data.users) {
                    const usersHtml = data.users.map(user => 
                        '<div class="user-item">' +
                            '<strong>' + user.identity_number + '</strong> - ' +
                            '<span class="role">' + user.role + '</span><br>' +
                            'Created: ' + new Date(user.created_at).toLocaleDateString() +
                        '</div>'
                    ).join('');
                    document.getElementById('users').innerHTML = usersHtml;
                } else {
                    document.getElementById('users').innerHTML = 'No users found';
                }
            } catch (error) {
                document.getElementById('users').innerHTML = 'Error loading users: ' + error.message;
            }
        }
        loadUsers();
    </script>
</body>
</html>`
		c.Header("Content-Type", "text/html")
		c.String(200, html)
	})

	// API routes
	authRoutes := router.Group("/api/auth")
	{
		authRoutes.POST("/register", authController.Register)
		authRoutes.POST("/login", authController.Login)
		authRoutes.POST("/validate-token", authController.ValidateToken)
		authRoutes.GET("/web/users", func(c *gin.Context) {
			users, err := userRepo.FindAll()
			if err != nil {
				c.JSON(http.StatusInternalServerError, gin.H{"error": "Failed to fetch users"})
				return
			}
			c.JSON(http.StatusOK, gin.H{"users": users})
		})
	}

	// Protected routes example
	protectedRoutes := router.Group("/api/auth/protected")
	protectedRoutes.Use(middleware.AuthMiddleware(authService))
	{
		protectedRoutes.GET("/profile", func(c *gin.Context) {
			user, _ := c.Get("user")
			c.JSON(200, gin.H{"user": user})
		})
	}

	// Get port from environment
	port := os.Getenv("PORT")
	if port == "" {
		port = "8081"
	}

	log.Printf("Auth Service starting on port %s", port)
	if err := router.Run(":" + port); err != nil {
		log.Fatal("Failed to start server:", err)
	}
}

