package main

import (
	"fmt"
	"net/http"
)

func middleware(method string, handler http.HandlerFunc) http.HandlerFunc{
	return func(w http.ResponseWriter, r *http.Request){
		if (r.Method != method) {
			w.WriteHeader(405) // OR statusnotallowed
			return
		}
		handler (w, r)
	}
}

func checkFriends(w http.ResponseWriter, r *http.Request){
	fmt.Fprintln(w, "You have no friends")
}

func sendFile(w http.ResponseWriter, r *http.Request){
	fmt.Fprintln(w, "Message successfully received with attached file.")
}

func main() {
	mux := http.NewServeMux()

	mux.HandleFunc("/vk/friends", middleware(http.MethodGet, checkFriends))
	mux.HandleFunc("/vk/send", middleware(http.MethodPost, sendFile))

	server := http.Server{
		Addr: "127.0.0.1:8080",
		Handler: mux,
	}

	defer server.Close()

	server.ListenAndServe()
}