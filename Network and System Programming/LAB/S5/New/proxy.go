package main

import (
	"fmt"
	"io"
	"net"
)

func handleProxy(client net.Conn){
	defer client.Close()

	server, err := net.Dial("tcp", "127.0.0.1:80")
	if err != nil {
		fmt.Println(err)
		return
	}
	defer server.Close()

	go io.Copy(client, server)
	io.Copy(server, client)
}

func main() {
	listener, err := net.Listen("tcp", "127.0.0.1:85")
	if err != nil {
		fmt.Println(err)
		return
	}

	defer listener.Close()

	for{
		client, err := listener.Accept()
		if err != nil {
			fmt.Println(err)
			return
		}
		go handleProxy(client)
	}
}