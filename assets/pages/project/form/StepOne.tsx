import * as React from 'react';
import { Checkbox, ControlLabel, DatePicker, DateRangePicker, Form, FormControl, FormGroup, Icon, IconButton, Input, InputPicker, Schema } from 'rsuite';
import { ItemDataType } from 'rsuite/lib/@types/common';
import MEvent from '../../../models/Event';
import Project from '../../../models/Project';
import eventService from '../../../services/event.service';
import moment from 'moment';

interface StepOneProps {
    validateStep: (event: React.SyntheticEvent<Element, Event>, step: number, ref: React.MutableRefObject<any>, value?: boolean) => void
    // handleInputChange: (value: string, { target }: React.SyntheticEvent<HTMLElement>) => void
    // events: InputPickerData[]
    // handleSelectEvent: (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => void
    // handleSelectDate: (date?: Date, event?: React.SyntheticEvent<HTMLElement>, property?: string) => void
    // handleCheck: (value: any, checked: boolean, event: React.SyntheticEvent<HTMLElement>) => void
    project: Project,
    setProject: React.Dispatch<React.SetStateAction<Project>>
    // projectId: number
}

interface InputPickerData {
    label: string;
    value: string;
}

const StepOne: React.FunctionComponent<StepOneProps> = (
    { 
        validateStep, 
        // handleInputChange, 
        // handleSelectEvent, 
        // handleSelectDate, 
        // handleCheck, 
        project ,
        setProject,
        // projectId
    }
) => {
    
    const model = Schema.Model({
        title : Schema.Types.StringType().isRequired('Le titre est obligatoire'),
        event: Schema.Types.NumberType().isRequired('L\'evenement est obligatoire'),
        deadlineDate: Schema.Types.DateType().isRequired('La date de deadline est obligatoire'),
        // startDate: Schema.Types.ObjectType().shape({
        //     startDate: Schema.Types.DateType().isRequired('La date de début du projet est obligatoire'),
        //     endDate: Schema.Types.DateType().isRequired('La date du projet est obligatoire')
        // }),
        // startDate: Schema.Types.ArrayType('testa').of(Schema.Types.DateType('test').isRequired('test')),
        // startDate: Schema.Types.ArrayType('testa').of(
        //     Schema.Types.ObjectType('dazdaz').shape({
        //         startDate: Schema.Types.DateType('test').isRequired('test'),
        //         endDate: Schema.Types.DateType('test').isRequired('test')
        //     })
        // ),
        // // startDate: Schema.Types.DateType("la date n'est pas valide").isRequired('test2'),
        description : Schema.Types.StringType().isRequired('Le description est obligatoire'),
    })

    const defaultFormValue = {
        title: project.title,
        event: project.event?.id,
        deadlineDate: project.deadlineDate ? moment(project.deadlineDate).toDate() : undefined,
        startDate: [
            project.startDate ? moment(project.startDate).toDate() : undefined, 
            project.endDate ? moment(project.endDate).toDate() : undefined
        ],
        description: project.description,
        transportFree: project.transportFree
    }

    const [formValue, setFormValue] = React.useState<Record<string, any>>(defaultFormValue)

    const formRef = React.useRef()
    const [events, setEvents] = React.useState([] as InputPickerData[])
    // const [formValue, setformValue] = React.useState({})

    const handleInputChange = (value: string, { target }: React.SyntheticEvent<HTMLElement>) => {
        let { name } = target as HTMLInputElement
        setProject({ ...project, [name]: value })
        // console.log(project)
    }

    const handleSelectEvent = (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
        console.log(value)
        let Mevent = new MEvent()
        Mevent.id = item.value
        Mevent.label = item.label
        // setSelectedEvent({...project, [name]: value})
        // let {name} = target
        let name = item.groupBy ?? ''
        // console.log(name)
        setProject({ ...project, [name]: Mevent })
        console.log(project)
    }

    const handleSelectDate = (date?: Date, event?: React.SyntheticEvent<HTMLElement>, property: string = 'startDate') => {
        // console.log(date)
        let newDate = moment(date).format('yy-MM-DD h:mm:ss')
        // console.log(property, newDate)
        // console.log(moment(newDate).toDate())
        setProject({ ...project, [property]: newDate })
        console.log(project)
    }

    const handleCheck = (value: any, checked: boolean, event: React.SyntheticEvent<HTMLElement>) => {
        // console.log(checked)
        setProject({ ...project, transportFree: checked })
        console.log(project)
    }

    React.useEffect(() => {
        console.log('stepone')
        async function init() {
            const events = await eventService.getEvents()
            const tabEvents = events.map((event) => {
                return { label: event.label, value: event.id, groupBy: "event" }
            })
            setEvents(tabEvents)
            setFormValue(defaultFormValue)
            console.log(defaultFormValue)
            // console.log(project)
            // setFormValue(project)
        }
        // console.log(formValue)
        init()
    }, [])

    React.useEffect(() => {
        console.log('stepone id')
        function init() {
            setFormValue(defaultFormValue)
            console.log(defaultFormValue)
        }
        // console.log(formValue)
        init()
    }, [project.id])

    // React.useEffect(() => {
    //     console.log('stepone projectId')
    //     function init() {
    //         setFormValue(defaultFormValue)
    //         console.log(defaultFormValue)
    //     }
    //     // console.log(formValue)
    //     init()
    // }, [projectId])

    return (
        <>
            <Form ref={formRef} model={model} formValue={formValue} onChange={formValue => setFormValue(formValue)}>
                <FormGroup>
                    <ControlLabel>Titre*</ControlLabel>            
                    {/* <Input name="title" onChange={handleInputCHange}></Input> */}
                    <FormControl name="title" onChange={handleInputChange}></FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Type d'évenement*</ControlLabel>
                    {/* <InputPicker id="idevent" data={events} style={{ width: 224 }} onSelect={handleSelect} /> */}
                    <FormControl name="event" data={events} style={{ width: 224 }} onSelect={handleSelectEvent} accepter={InputPicker}></FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Deadline*</ControlLabel>
                    {/* <DatePicker onOk={(date, event?) => handleSelectDate(date, event, 'deadlineDate')} /> */}
                    <FormControl
                        name="deadlineDate"
                        onOk={(date: Date, event?: React.SyntheticEvent<HTMLElement, Event>) => handleSelectDate(date, event, 'deadlineDate')}
                        accepter={DatePicker}>
                    </FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Project date*</ControlLabel>
                    {/* <DateRangePicker onSelect={(date, event?) => handleSelectDate(date, event)}
                        onOk={(date: [Date?, Date?], event?) => handleSelectDate(date[1], event, 'endDate')} /> */}
                    <FormControl rows={5}  name="startDate" 
                        onSelect={(date: Date, event?:React.SyntheticEvent<HTMLElement, Event>) => handleSelectDate(date, event)}
                        onOk={(date: [Date?, Date?], event?:React.SyntheticEvent<HTMLElement, Event>) => handleSelectDate(date[1], event, 'endDate')} 
                        accepter={DateRangePicker} 
                    />
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Description*</ControlLabel>
                    {/* <Input componentClass="textarea" name="description" onChange={handleInputChange}></Input> */}
                    <FormControl rows={5}  name="description" onChange={handleInputChange} componentClass="textarea"/>
                </FormGroup>

                <FormGroup>
                    {/* <ControlLabel>Transport gratuit</ControlLabel> */}
                    <Checkbox name="transportFree" onChange={handleCheck}>Transport gratuit</Checkbox>
                </FormGroup>
                <IconButton onClick={(event) => validateStep(event, 1, formRef)} icon={<Icon icon="arrow-right" />} placement="right" type="submit">
                Suivant
            </IconButton>
                {/* <IconButton icon={<Icon icon="arrow-right" />} placement="right" type="submit">
                    Suivant
                </IconButton> */}
            </Form>
        </>
    );
}

export default StepOne;