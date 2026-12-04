import java.io.*;
import java.util.Scanner;

public class Padre {
    public static void main(String[] args) {
        Scanner entradaUsuario = new Scanner(System.in);

        try {
           
            System.out.print("[PADRE] Ingrese una serie de números separados por comas (ej. 10,20,30): ");
            String serieNumeros = entradaUsuario.nextLine();

        
            ProcessBuilder pb = new ProcessBuilder("java", "Hijo");
            Process procesoHijo = pb.start();

           
            PrintWriter escritor = new PrintWriter(new OutputStreamWriter(procesoHijo.getOutputStream()), true);
            BufferedReader lector = new BufferedReader(new InputStreamReader(procesoHijo.getInputStream()));

           
            System.out.println("[PADRE] Enviando serie de números al proceso Hijo...");
            escritor.println(serieNumeros);

        
            String respuesta = lector.readLine();
            System.out.println("[PADRE] Respuesta recibida del Hijo: " + respuesta);

        
            procesoHijo.waitFor();
            System.out.println("[PADRE] Proceso hijo finalizado correctamente.");

        } catch (Exception e) {
            System.err.println("[PADRE] Error durante la comunicación IPC:");
            e.printStackTrace();
        } finally {
            entradaUsuario.close();
        }
    }
}