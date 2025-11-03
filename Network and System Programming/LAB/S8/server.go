package main

import (
	"fmt"
	"io"
	"net/http"
)

func middleware(method string, handlerFunc http.HandlerFunc)http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request){
		if r.Method != method{
			fmt.Fprintln(w, "Method is not Allowed")
			return
		}
		handlerFunc(w, r)
	}
}

func welcomeHandler(w http.ResponseWriter, r *http.Request){
	fmt.Fprintln(w, "Welcome...")
}

func postHandler(w http.ResponseWriter, r *http.Request){
	data, err := io.ReadAll(r.Body)
	if err != nil{
		fmt.Println(err)
		return
	}
	fmt.Println("Client message: ", string(data))
}

func main() {
	mux := http.NewServeMux()
	mux.HandleFunc("/welcome", middleware(http.MethodGet, welcomeHandler))
	mux.HandleFunc("/post", middleware(http.MethodPost, postHandler))

	server := http.Server{
		Addr: "localhost:1234",
		Handler: mux,
	}
	err := server.ListenAndServeTLS("cert.pem", "key.pem")
	if err != nil{
		fmt.Println(err)
		return
	}
}