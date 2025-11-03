package main

import (
	"encoding/json"
	"fmt"
	"io"
	"main/request"
	"net/http"
)

func handleLogin(w http.ResponseWriter, r *http.Request){
	body, err := io.ReadAll(r.Body)
	if err != nil {
		panic(err)
	}
	defer r.Body.Close()

	var loginRequest request.LoginRequest
	err = json.Unmarshal(body, &loginRequest)
	if err != nil {
		panic(err)
	}

	fmt.Println("User input: ", loginRequest,)
	fmt.Fprint(w, "Login sucessful")
}

func main() {
	mux := http.NewServeMux()
	mux.HandleFunc("/login", handleLogin)
	
	server := http.Server{
		Addr: "localhost:8080",
		Handler: mux,
	}

	err := server.ListenAndServe()
	if err != nil{
		panic(err)
	}

}