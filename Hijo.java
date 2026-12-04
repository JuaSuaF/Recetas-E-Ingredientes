import java.util.Scanner;

public class Hijo {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        
       
        if (scanner.hasNextLine()) {
            String entrada = scanner.nextLine();
            
         
            String[] numeros = entrada.split(",");
            
           
            int suma = 0;
            for (String num : numeros) {
                suma += Integer.parseInt(num.trim());
            }
            
         
            System.out.println("RESULTADO_SUMA:" + suma);
        }
        
        scanner.close();
    }
}