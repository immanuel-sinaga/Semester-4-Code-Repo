package main

import (
	"encoding/json"
	"fmt"
	"io"
	"log"
	"main/model"
	"net/http"
)

var user model.User

func homeHandler(w http.ResponseWriter, r *http.Request) {
	log.Println("User go to home page")
	fmt.Fprintln(w, "Welcome to home page")
}

func profileHandler(w http.ResponseWriter, r *http.Request) {
	log.Println("User go to profile page")
	jsonData, err := json.Marshal(user)
	if err != nil {
		panic(err)
	}
	w.Write(jsonData)
}

func updateHandler(w http.ResponseWriter, r *http.Request) {
	log.Println("User go to update profile page")
	data, err := io.ReadAll(r.Body)
	if err != nil {
		panic(err)
	}
	var newUser model.User
	err = json.Unmarshal(data, &newUser)
	if err != nil {
		panic(err)
	}
	user.Name = newUser.Name
	user.Password = newUser.Password
}

func middleware(method string, handlerFunc http.HandlerFunc) http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request) {
		if r.Method != method {
			log.Println("Method is not allowed")
			http.Error(w, "Method is not allowed", http.StatusMethodNotAllowed)
			return
		}
		handlerFunc(w, r)
	}
}

func main() {
	user.Name = "Philip"
	user.Password = "Purnama"
	mux := http.NewServeMux()
	mux.HandleFunc("/home", middleware(http.MethodGet, homeHandler))
	mux.HandleFunc("/profile", middleware(http.MethodGet, profileHandler))
	mux.HandleFunc("/update", middleware(http.MethodPost, updateHandler))
	server := http.Server{
		Addr:    "localhost:1234",
		Handler: mux,
	}

	err := server.ListenAndServe()
	if err != nil {
		panic(err)
	}
}
