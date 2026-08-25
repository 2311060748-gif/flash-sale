package internal

import com.kms.katalon.core.configuration.RunConfiguration
import com.kms.katalon.core.main.TestCaseMain


/**
 * This class is generated automatically by Katalon Studio and should not be modified or deleted.
 */
public class GlobalVariable {
     
    /**
     * <p>Profile default : URL g&#7889;c c&#7911;a &#7913;ng d&#7909;ng</p>
     */
    public static Object BASE_URL
     
    /**
     * <p>Profile default : URL trang &#273;&#259;ng nh&#7853;p</p>
     */
    public static Object LOGIN_URL
     
    /**
     * <p>Profile default : URL trang &#273;&#259;ng k&yacute;</p>
     */
    public static Object REGISTER_URL
     
    /**
     * <p>Profile default : URL trang Flash Sale ch&iacute;nh</p>
     */
    public static Object FLASH_SALE_URL
     
    /**
     * <p>Profile default : Email t&agrave;i kho&#7843;n test</p>
     */
    public static Object TEST_EMAIL
     
    /**
     * <p>Profile default : M&#7853;t kh&#7849;u t&agrave;i kho&#7843;n test</p>
     */
    public static Object TEST_PASSWORD
     
    /**
     * <p>Profile default : T&ecirc;n t&agrave;i kho&#7843;n test</p>
     */
    public static Object TEST_NAME
     
    /**
     * <p>Profile default : Th&#7901;i gian ch&#7901; m&#7863;c &#273;&#7883;nh (gi&acirc;y)</p>
     */
    public static Object TIMEOUT
     

    static {
        try {
            def selectedVariables = TestCaseMain.getGlobalVariables('default')
			selectedVariables += TestCaseMain.getGlobalVariables(RunConfiguration.getExecutionProfile())
    
            BASE_URL = selectedVariables['BASE_URL']
            LOGIN_URL = selectedVariables['LOGIN_URL']
            REGISTER_URL = selectedVariables['REGISTER_URL']
            FLASH_SALE_URL = selectedVariables['FLASH_SALE_URL']
            TEST_EMAIL = selectedVariables['TEST_EMAIL']
            TEST_PASSWORD = selectedVariables['TEST_PASSWORD']
            TEST_NAME = selectedVariables['TEST_NAME']
            TIMEOUT = selectedVariables['TIMEOUT']
            
        } catch (Exception e) {
            TestCaseMain.logGlobalVariableError(e)
        }
    }
}
