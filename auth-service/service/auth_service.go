package service

import (
	"errors"
	"os"
	"time"

	"auth-service/models"
	"auth-service/repository"

	"github.com/golang-jwt/jwt/v5"
	"golang.org/x/crypto/bcrypt"
)

type AuthService interface {
	Register(identityNumber, password string, role models.Role) (*models.User, string, error)
	Login(identityNumber, password string) (*models.User, string, error)
	ValidateToken(tokenString string) (*models.User, error)
}

type authService struct {
	userRepo repository.UserRepository
}

func NewAuthService(userRepo repository.UserRepository) AuthService {
	return &authService{userRepo: userRepo}
}

type Claims struct {
	UserID         string       `json:"user_id"`
	IdentityNumber string       `json:"identity_number"`
	Role           models.Role  `json:"role"`
	jwt.RegisteredClaims
}

func (s *authService) Register(identityNumber, password string, role models.Role) (*models.User, string, error) {
	// Check if user already exists
	existingUser, _ := s.userRepo.FindByIdentityNumber(identityNumber)
	if existingUser != nil {
		return nil, "", errors.New("user with this identity number already exists")
	}

	// Hash password
	hashedPassword, err := bcrypt.GenerateFromPassword([]byte(password), bcrypt.DefaultCost)
	if err != nil {
		return nil, "", err
	}

	// Create user
	user := &models.User{
		IdentityNumber: identityNumber,
		Password:       string(hashedPassword),
		Role:           role,
	}

	if err := s.userRepo.Create(user); err != nil {
		return nil, "", err
	}

	// Generate JWT token
	token, err := s.generateToken(user)
	if err != nil {
		return nil, "", err
	}

	return user, token, nil
}

func (s *authService) Login(identityNumber, password string) (*models.User, string, error) {
	// Find user
	user, err := s.userRepo.FindByIdentityNumber(identityNumber)
	if err != nil {
		return nil, "", errors.New("invalid credentials")
	}

	// Verify password
	err = bcrypt.CompareHashAndPassword([]byte(user.Password), []byte(password))
	if err != nil {
		return nil, "", errors.New("invalid credentials")
	}

	// Generate JWT token
	token, err := s.generateToken(user)
	if err != nil {
		return nil, "", err
	}

	return user, token, nil
}

func (s *authService) ValidateToken(tokenString string) (*models.User, error) {
	secret := os.Getenv("JWT_SECRET")
	if secret == "" {
		secret = "default-secret-key"
	}

	token, err := jwt.ParseWithClaims(tokenString, &Claims{}, func(token *jwt.Token) (interface{}, error) {
		return []byte(secret), nil
	})

	if err != nil {
		return nil, err
	}

	if claims, ok := token.Claims.(*Claims); ok && token.Valid {
		user, err := s.userRepo.FindByID(claims.UserID)
		if err != nil {
			return nil, errors.New("user not found")
		}
		return user, nil
	}

	return nil, errors.New("invalid token")
}

func (s *authService) generateToken(user *models.User) (string, error) {
	secret := os.Getenv("JWT_SECRET")
	if secret == "" {
		secret = "default-secret-key"
	}

	claims := &Claims{
		UserID:         user.ID.String(),
		IdentityNumber: user.IdentityNumber,
		Role:           user.Role,
		RegisteredClaims: jwt.RegisteredClaims{
			ExpiresAt: jwt.NewNumericDate(time.Now().Add(24 * time.Hour)),
			IssuedAt:  jwt.NewNumericDate(time.Now()),
			NotBefore: jwt.NewNumericDate(time.Now()),
		},
	}

	token := jwt.NewWithClaims(jwt.SigningMethodHS256, claims)
	return token.SignedString([]byte(secret))
}

