package main

import (
	"encoding/binary"
	"fmt"
	"net"
)

func handleServer(conn net.Conn) {
	defer conn.Close()
	var size uint32

	err := binary.Read(conn, binary.BigEndian, &size)
	if err != nil {
		fmt.Println(err)
		return
	}

	buffer := make([]byte, size)
	conn.Read([]byte(buffer))
	recieve := string(buffer)
	fmt.Println("Server RECIEVED: ", recieve)

	response := "Your messege: " + recieve
	binary.Write(conn, binary.BigEndian, uint32(len(response)))
	conn.Write([]byte(response))
	_, err = conn.Write([]byte(response))
	if err != nil {
		fmt.Println(err)
		return
	}
}

func main() {
	listener, err := net.Listen("tcp", "127.0.0.1:80")
	if err != nil {
		fmt.Println(err)
		return
	}

	defer listener.Close()

	for {
		conn, err := listener.Accept()
		if err != nil {
			fmt.Println(err)
			return
		}
		go handleServer(conn)
	}
}
