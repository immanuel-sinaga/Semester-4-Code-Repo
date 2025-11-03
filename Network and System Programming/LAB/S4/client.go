package main

import (
	"fmt"
	"net"
)

func main() {
	conn, err := net.Dial("udp", "127.0.0.1:8080")
	if err != nil{
		panic(err)
	}
	defer conn.Close()
	_, err = conn.Write([]byte("Hello server!"))
	if err != nil{
		panic(err)
	}
	fmt.Println("Messege sent!")
	buffer := make([]byte, 1024)
	n, err := conn.Read(buffer)
	if err != nil{
		panic(err)
	}
	fmt.Println("Messege from server: ", string(buffer[:n]))
}